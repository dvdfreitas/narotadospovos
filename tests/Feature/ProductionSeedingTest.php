<?php

use App\Models\Donation;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DonationSeeder;
use Database\Seeders\ProductSeeder;

it('repõe os preços do bazar sem duplicar produtos ou variantes', function () {
    app()->detectEnvironment(fn () => 'production');
    $this->artisan('db:seed', ['--class' => ProductSeeder::class, '--force' => true])->assertSuccessful();

    $ids = ProductVariant::orderBy('id')->pluck('id')->all();
    ProductVariant::query()->update(['price' => '0.01']);

    $this->artisan('db:seed', ['--class' => ProductSeeder::class, '--force' => true])->assertSuccessful();

    expect(Product::count())->toBe(7)
        ->and(ProductVariant::orderBy('id')->pluck('id')->all())->toBe($ids)
        ->and(ProductVariant::orderBy('id')->pluck('price')->all())
        ->toBe(['10.00', '20.00', '5.00', '20.00', '12.00', '3.50', '30.00']);
});

it('conclui o seeding de produção sem Faker nem contas ou donativos fictícios', function () {
    app()->detectEnvironment(fn () => 'production');
    app()->bind(\Faker\Generator::class, function () {
        throw new RuntimeException('Faker não está disponível em produção.');
    });

    $this->artisan('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true])->assertSuccessful();

    expect(ProductVariant::count())->toBe(7)
        ->and(User::count())->toBe(0)
        ->and(Donation::count())->toBe(0);
});

it('também impede donativos fictícios quando o seeder é chamado diretamente em produção', function () {
    app()->detectEnvironment(fn () => 'production');
    app()->bind(\Faker\Generator::class, function () {
        throw new RuntimeException('Faker não está disponível em produção.');
    });

    $this->artisan('db:seed', ['--class' => DonationSeeder::class, '--force' => true])->assertSuccessful();

    expect(Donation::count())->toBe(0);
});
