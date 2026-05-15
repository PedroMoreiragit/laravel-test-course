<?php

use App\Services\PriceCalculator;
use InvalidArgumentException;

describe("PriceCalculator - Percentage Discount", function () {
    it('applies percentage discount', function () {
        $calc = new PriceCalculator();

        expect($calc->applyPercentageDiscount(100, 20))->toBe(80.0);
    });

    it('round discounted price', function () {
        $calc = new PriceCalculator();

        expect($calc->applyPercentageDiscount(100, 12.345))->toBe(87.66);
    });

});

describe("PriceCalculator - Fixed Discount", function () {
    it('applies fixed discount', function () {
        $calc = new PriceCalculator();
        expect($calc->applyFixedDiscount(100, 20))
            ->toBe(80.0);
    });

    it('never returns a negative price', function () {
        $calc = new PriceCalculator();

        expect($calc->applyFixedDiscount(50, 100))
            ->toBe(0.00);
    });

    it('theows for negative fixed amout', function () {
        $calc = new PriceCalculator();

        expect(fn() => $calc->applyFixedDiscount(100, -10))
            ->toThrow(InvalidArgumentException::class);
    });
});

describe('Price calculator - Add Tax & final price', function () {

    it('adds tax to the price', function () {
        $calc = new PriceCalculator();

        expect($calc->addTax(100, 10))->toBe(110.00);
    });

    it('rounds taxed price', function () {
        $calc = new PriceCalculator();

        expect($calc->addTax(100, 12.345))->toBe(112.35);
    });

    it('calculates final price with discount and tax', function () {
        $calc = new PriceCalculator();

        expect($calc->finalPrice(100, 10, 5))->toBe(94.50);
    });

});
