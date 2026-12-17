<?php

namespace Tests\Unit;

use App\Contracts\Reportable;
use App\Domain\Property\InstallmentCalculator;
use App\Domain\Property\PropertyCode;
use App\Domain\Property\PropertyInquiry;
use App\Domain\Property\PropertyListing;
use App\Domain\Property\SmartMatcher;
use App\Domain\Reports\AbstractPropertyReport;
use App\Domain\Reports\AdminPropertyReport;
use App\Domain\Reports\UserPropertyReport;
use App\Exceptions\InvalidPropertyOperationException;
use App\Models\Category;
use App\Models\Location;
use App\Models\Property;
use PHPUnit\Framework\TestCase;

class DomainPboTest extends TestCase
{
    public function test_property_listing_encapsulation_and_state_transition(): void
    {
        $listing = new PropertyListing('  Villa Indah  ', 900000000);
        $this->assertSame('Villa Indah', $listing->getTitle());
        $this->assertSame(900000000.0, $listing->getPrice());
        $this->assertSame('tersedia', $listing->getStatus());

        $listing->markAsSold();
        $this->assertSame('terjual', $listing->getStatus());

        $this->expectException(InvalidPropertyOperationException::class);
        $listing->markAsSold();
    }

    public function test_property_listing_rejects_invalid_price(): void
    {
        $this->expectException(InvalidPropertyOperationException::class);
        new PropertyListing('Rumah', 0);
    }

    public function test_installment_calculator_simulation_and_exception(): void
    {
        $sim = InstallmentCalculator::simulate(1000000000, 20, 8, 15);
        $this->assertSame(200000000.0, $sim['down_payment']);
        $this->assertSame(800000000.0, $sim['principal']);
        $this->assertSame(180, $sim['months']);
        $this->assertGreaterThan(7000000, $sim['monthly_installment']);

        $this->expectException(InvalidPropertyOperationException::class);
        InstallmentCalculator::monthly(-100);
    }

    public function test_property_code_static_generation(): void
    {
        $code = PropertyCode::generate('PRP');
        $this->assertStringStartsWith('PRP-', $code);
        $this->assertGreaterThan(10, strlen($code));
    }

    public function test_property_inquiry_allows_today_and_rejects_past(): void
    {
        $todayInquiry = new PropertyInquiry(1, 1, date('Y-m-d'));
        $this->assertTrue($todayInquiry->validate());

        $this->expectException(InvalidPropertyOperationException::class);
        (new PropertyInquiry(1, 1, '2020-01-01'))->validate();
    }

    public function test_reports_implement_interface_abstraction_and_polymorphism(): void
    {
        $records = [];
        for ($i = 1; $i <= 7; $i++) {
            $records[] = ['title' => 'Properti ' . $i, 'price' => 100000000 * $i, 'status' => 'tersedia'];
        }

        $adminReport = new AdminPropertyReport($records);
        $userReport = new UserPropertyReport($records);

        $this->assertInstanceOf(Reportable::class, $adminReport);
        $this->assertInstanceOf(AbstractPropertyReport::class, $adminReport);
        $this->assertCount(7, $adminReport->generate()['records']);
        $this->assertCount(5, $userReport->generate()['records']);
    }

    public function test_smart_matcher_validates_budget_and_scores_properties(): void
    {
        $property = new Property([
            'title' => 'Rumah Contoh',
            'price' => 800000000,
            'type' => 'dijual',
            'status' => 'tersedia',
            'bedrooms' => 3,
            'bathrooms' => 2,
            'area' => 120,
            'category_id' => 1,
        ]);
        $property->setRelation('location', new Location(['city' => 'Bandar Lampung', 'province' => 'Lampung']));
        $property->setRelation('category', new Category(['name' => 'Rumah']));

        $matcher = new SmartMatcher([
            'min_budget' => 500000000,
            'max_budget' => 1000000000,
            'city' => 'Bandar Lampung',
            'type' => 'dijual',
            'min_bedrooms' => 3,
        ]);

        $result = $matcher->evaluate($property);
        $this->assertSame(100, $result['score']);
        $this->assertSame('Sangat Cocok', $result['label']);

        $this->expectException(InvalidPropertyOperationException::class);
        new SmartMatcher(['min_budget' => 900000000, 'max_budget' => 500000000]);
    }
}

