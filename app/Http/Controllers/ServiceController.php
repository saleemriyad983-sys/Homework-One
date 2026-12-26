<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServiceController extends Controller
{
    private function services(): array
    {
        return [
            1 => [
                'id' => 1,
                'name' => 'تنظيف وتلميع الأسنان',
                'category' => 'preventive',
                'price' => 45,
                'duration' => '30 دقيقة',
                'description' => 'إزالة الجير والتصبغات السطحية مع تلميع وقائي.',
            ],
            2 => [
                'id' => 2,
                'name' => 'حشوة تجميلية ضوئية',
                'category' => 'restorative',
                'price' => 80,
                'duration' => '45 دقيقة',
                'description' => 'ترميم التسوس بلون مطابق للسن الطبيعي.',
            ],
            3 => [
                'id' => 3,
                'name' => 'تبييض الأسنان بالليزر',
                'category' => 'cosmetic',
                'price' => 120,
                'duration' => '60 دقيقة',
                'description' => 'تفتيح آمن لعدة درجات في جلسة واحدة.',
            ],
            4 => [
                'id' => 4,
                'name' => 'علاج عصب (جذور)',
                'category' => 'endodontics',
                'price' => 150,
                'duration' => '75 دقيقة',
                'description' => 'تنظيف وحشو قنوات الجذور بدقة لتسكين الألم.',
            ],
            5 => [
                'id' => 5,
                'name' => 'فحص واستشارة شاملة',
                'category' => 'preventive',
                'price' => 30,
                'duration' => '20 دقيقة',
                'description' => 'تقييم سريري وخطة علاجية مبدئية.',
            ],
        ];
    }

    public function index(): View
    {
        $services = $this->services();

        return view('services.index', compact('services'));
    }

    public function show(string $id): View
    {
        $services = $this->services();
        $key = (int) $id;

        abort_unless(isset($services[$key]), 404);

        $service = $services[$key];

        return view('services.show', compact('service'));
    }
}
