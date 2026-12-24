const forms = { none: 0, one: 1, few: 2, many: 3 }

export const selectRussianPlural = (count: number): number => {
    const lastTwoDigits = count % 100
    const lastDigit = count % 10
    const isTeen = lastTwoDigits >= 11 && lastTwoDigits <= 14

    if (count === 0) {
        return forms.none
    }

    if (lastDigit === 1 && !isTeen) {
        return forms.one
    }

    return lastDigit >= 2 && lastDigit <= 4 && !isTeen ? forms.few : forms.many
}
