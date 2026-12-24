<?php

declare(strict_types=1);

use App\Domains\Identity\Infrastructure\Persistence\UserRecord;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Cookie;

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\travel;

function registrationInput(array $overrides = []): array
{
    return [
        'phone' => '8 (999) 123-45-67',
        'code' => '0000',
        'first_name' => 'Иван',
        'last_name' => 'Петров',
        ...$overrides,
    ];
}

it('регистрирует по телефону и сразу начинает сессию', function (): void {
    requestCode('+79991234567');

    postJson('/register', registrationInput())->assertNoContent();

    getJson('/api/v1/me')
        ->assertOk()
        ->assertJsonPath('first_name', 'Иван')
        ->assertJsonPath('phone', '+79991234567');
});

it('не создаёт второй аккаунт на тот же номер', function (): void {
    $user = registeredUser('+79991234567');
    requestCode('+79991234567');

    postJson('/register', registrationInput(['first_name' => 'Пётр']))
        ->assertNoContent();

    getJson('/api/v1/me')->assertJsonPath('id', $user->id->toString());
    assertDatabaseCount('users', 1);
    assertDatabaseHas('users', ['first_name' => 'Пётр']);
});

it('не пускает с неверным кодом', function (): void {
    requestCode('+79991234567');

    postJson('/register', registrationInput(['code' => '1111']))->assertJsonValidationErrorFor('code');

    assertDatabaseCount('users', 0);
    assertGuest();
});

it('не принимает код, который не запрашивали', function (): void {
    postJson('/register', registrationInput())->assertJsonValidationErrorFor('code');
});

it('не принимает один код дважды', function (): void {
    registeredUser('+79991234567');
    requestCode('+79991234567');

    postJson('/login', ['phone' => '+79991234567', 'code' => '0000'])->assertNoContent();
    postJson('/logout')->assertNoContent();
    postJson('/login', ['phone' => '+79991234567', 'code' => '0000'])->assertJsonValidationErrorFor('code');
});

it('блокирует подбор кода даже после повторного запроса', function (): void {
    registeredUser('+79991234567');
    requestCode('+79991234567');

    foreach (range(1, 5) as $attempt) {
        postJson('/login', ['phone' => '+79991234567', 'code' => '1111'])->assertUnprocessable();
    }

    postJson('/login', ['phone' => '+79991234567', 'code' => '0000'])->assertTooManyRequests();

    travel(61)->seconds();
    requestCode('+79991234567');
    postJson('/login', ['phone' => '+79991234567', 'code' => '0000'])
        ->assertUnprocessable()
        ->assertJsonPath('code', 'too_many_verification_attempts');
});

it('сообщает об ошибке на языке клиента', function (string $locale, string $message): void {
    requestCode('+79991234567');

    postJson('/login', ['phone' => '+79991234567', 'code' => '0000'], ['Accept-Language' => $locale])
        ->assertUnprocessable()
        ->assertJsonPath('errors.phone.0', $message);
})->with([
    'русский' => ['ru', 'Этот номер ещё не зарегистрирован.'],
    'английский' => ['en', 'This phone number is not registered yet.'],
    'неизвестный' => ['de', 'Этот номер ещё не зарегистрирован.'],
]);

it('отклоняет неверный номер', function (): void {
    postJson('/api/v1/verification-codes', ['phone' => '123'])->assertJsonValidationErrorFor('phone');
});

it('завершает сессию', function (): void {
    signInAs(registeredUser()->id);

    postJson('/logout')->assertNoContent();

    assertGuest('web');
});

it('запоминает вход только по просьбе', function (bool $remember): void {
    $user = registeredUser('+79991234567');
    requestCode('+79991234567');

    $response = postJson('/login', ['phone' => '+79991234567', 'code' => '0000', 'remember' => $remember]);

    $rememberCookies = collect($response->headers->getCookies())
        ->filter(fn (Cookie $cookie): bool => str_starts_with($cookie->getName(), 'remember_web'));
    expect($rememberCookies)->toHaveCount($remember ? 1 : 0)
        ->and(UserRecord::query()->find($user->id->toString())->remember_token !== null)->toBe($remember);
})->with([true, false]);

it('не показывает профиль без входа', function (): void {
    getJson('/api/v1/me')->assertUnauthorized();
});

it('отвечает ошибкой проверки, когда вместо телефона пришёл список', function (string $path): void {
    postJson($path, ['phone' => ['+79991234567'], 'code' => '0000'])->assertJsonValidationErrorFor('phone');
})->with(['/login', '/register', '/api/v1/verification-codes']);

it('не меняет аккаунт и не тратит код, если вход уже выполнен', function (): void {
    $signedIn = registeredUser('+79991234567');
    registeredUser('+79997654321');
    requestCode('+79997654321');
    signInAs($signedIn->id);

    postJson('/login', ['phone' => '+79997654321', 'code' => '0000'])->assertNoContent();
    getJson('/api/v1/me')->assertJsonPath('id', $signedIn->id->toString());

    postJson('/logout')->assertNoContent();
    postJson('/login', ['phone' => '+79997654321', 'code' => '0000'])->assertNoContent();
    Auth::forgetGuards();
    getJson('/api/v1/me')->assertJsonPath('phone', '+79997654321');
});
