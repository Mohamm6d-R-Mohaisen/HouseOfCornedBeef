<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\AdminNotification;
use App\Models\About;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Client;
use App\Models\Consultation;
use App\Models\MenuItem;

use App\Models\Section;
 
use App\Models\Contact;
use App\Models\Event;
use App\Models\Instagram;
use App\Models\Menu;
use App\Models\Newsletter;
use App\Models\Slider;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Models\Setting;
use App\Models\TextSlider;

class HomeController extends Controller
{
    public function home()
    {
        $data['sliders'] = Slider::get();
        $data['clients'] = Client::get();
        $data['instagrams'] = Instagram::get();
        $data['categories'] = Category::where('is_home', true)->get();
        $data['menus'] = Menu::with(['items' => function($query) {
            $query->where('is_home', true);
        }])->where('is_home', true)->get();      
          $data['testimonials'] = Testimonial::get();
        $data['events'] = Event::get();
        $data['about'] = About::with(['tabs','openingHours' => function ($query) {
                            $query->orderByRaw("FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')");
                        }])->first();
        $data['text_sliders'] = TextSlider::get();
        $data['sections'] = Section::whereIn('key', [
            'menu_section',
            'category_section',
            'testimonial_section',
            'text_slider_section',
            'event_section',
            'instagram_section',
            'client_section',
        ])->get()->keyBy('key');

        return view('frontend.home', $data);
    }

    public function menu()
    {
        $data['menus'] = Menu::with('items')->get();
        $data['about'] = About::first();
        $data['sections'] = Section::whereIn('key', [
            'category_section',
            'menu_section',
        ])->get()->keyBy('key');

        return view('frontend.menu', $data);
    }

    public function storeConsultation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'required|string|max:20',
            'service' => 'required', // تأكد من اختيار خدمة صحيحة
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $message = Consultation::create($request->all());
        $email = Setting::where('key','email')->first()->value;
        Mail::to($email)->send(new AdminNotification($message, 'consultation'));

        return response()->json([
            'message' => 'Your consultation request has been received successfully!'
        ]);
    }

    public function storeNewsletter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:newsletters,email',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 422);
        }

        Newsletter::create([
            'email' => $request->email,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Thanks for subscribing!']);
    }

    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'persons' => 'required|integer|min:1|max:6',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
        ]);

        Booking::create($validated);

        return response()->json(['message' => 'Booking saved successfully.']);
    }

    public function gallery()
    {
        $images = [];

        // 1. Categories (where is_home = true مثلاً)
        $categories = Category::where('is_home', true)->get();
        foreach ($categories as $cat) {
            $images[] = [
                'path' => $cat->image,
                'type' => 'category',
                // 'link' => route('categories.show', $cat), // مثال لرابط التفاصيل
            ];
        }

        // 2. Events (active only)
        $events = Event::where('is_active', true)->get();
        foreach ($events as $ev) {
            $images[] = [
                'path' => $ev->image,
                'type' => 'event',
                // 'link' => route('events.show', $ev),
            ];
        }

        // 3. Instagram posts
        $instas = Instagram::where('is_active', true)->get();
        foreach ($instas as $ins) {
            $images[] = [
                'path' => $ins->image,
                'type' => 'instagram',
                // 'link' => $ins->link,
            ];
        }

        // 4. Menu Items (home featured)
        $menus = MenuItem::where('is_home', true)->orderBy('order')->get();
        foreach ($menus as $mi) {
            $images[] = [
                'path' => $mi->image,
                'type' => 'menu',
                // 'link' => route('menu-items.show', $mi),
            ];
        }

        // اختياري: يمكنك خلط الصور أو ترتيبها بشكل عشوائي
        shuffle($images);

        return view('frontend.gallery', compact('images'));
 
    }
}
