<?php

declare(strict_types=1);

return [
    'array' => 'Поле «:attribute» заполнено неверно.',
    'between' => ['numeric' => 'Укажите число от :min до :max.'],
    'boolean' => 'Поле «:attribute» заполнено неверно.',
    'date_format' => 'Поле «:attribute» заполнено неверно.',
    'digits' => 'Код состоит из :digits цифр.',
    'enum' => 'Поле «:attribute» заполнено неверно.',
    'integer' => 'Поле «:attribute» должно быть целым числом.',
    'list' => 'Поле «:attribute» заполнено неверно.',
    'max' => ['string' => 'Не больше :max символов.', 'array' => 'Слишком много интервалов.'],
    'min' => ['array' => 'Выберите хотя бы один рабочий день.'],
    'regex' => 'Поле «:attribute» заполнено неверно.',
    'required' => 'Заполните поле «:attribute».',
    'required_if' => 'Заполните поле «:attribute».',
    'string' => 'Поле «:attribute» заполнено неверно.',
    'timezone' => 'Неизвестный часовой пояс.',

    'custom' => [
        'phone' => ['regex' => 'Проверьте номер телефона.'],
        'intervals' => ['required' => 'Выберите хотя бы один рабочий день.'],
    ],

    'attributes' => [
        'business_name' => 'название бизнеса',
        'capacity' => 'количество участников',
        'code' => 'код',
        'first_name' => 'имя',
        'format' => 'формат записи',
        'intervals' => 'рабочее время',
        'last_name' => 'фамилия',
        'phone' => 'телефон',
        'starts_at' => 'время',
        'timezone' => 'часовой пояс',
    ],
];
