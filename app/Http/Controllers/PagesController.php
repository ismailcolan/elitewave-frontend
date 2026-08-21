<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;

class PagesController extends Controller
{
    protected $validPages = [
        'about' => ['about'],
        'services' => [
            'services',
            'services-2',
            'services-3',
            'services-carousel',
            'services-carousel-2',
            'services-carousel-3',
            'service-d-safety-reliable',
            'service-d-real-time-tracking',
            'service-d-on-time-delivery',
            'service-d-worldwide-transport',
            'service-d-one-step-solutions',
            'service-d-24-7-important'
        ],
        'projects' => [
            'projects',
            'projects-2',
            'projects-3',
            'projects-carousel',
            'projects-carousel-2',
            'projects-carousel-3',
            'project-details'
        ],
        'team' => ['team', 'team-2', 'team-carousel', 'team-carousel-2', 'team-details'],
        'testimonials' => ['testimonials', 'testimonials-2', 'testimonials-carousel', 'testimonials-carousel-2'],
        'gallery' => ['gallery', 'gallery-filter', 'gallery-grid', 'gallery-carousel'],
        'pricing' => ['pricing', 'pricing-carousel'],
        'faq' => ['faq'],
        'products' => ['products', 'products-left', 'products-right', 'products-carousel', 'product-details'],
        'cart' => ['cart'],
        'checkout' => ['checkout'],
        'blog' => [
            'blog-grid',
            'blog-grid-left',
            'blog-grid-right',
            'blog-grid-2',
            'blog-grid-2-left',
            'blog-grid-2-right',
            'blog-grid-3',
            'blog-grid-3-left',
            'blog-grid-3-right',
            'blog-grid-4',
            'blog-grid-4-left',
            'blog-grid-4-right',
            'blog-carousel',
            'blog-carousel-2',
            'blog-carousel-3',
            'blog-carousel-4',
            'blog-list',
            'blog-list-left',
            'blog-list-right',
            'blog-list-carousel',
            'blog-details',
            'blog-details-left',
            'blog-details-right'
        ],
        'contact' => ['contact']
    ];

    public function show($page)
    {
        $allPages = array_merge(array_keys($this->validPages), ...array_values($this->validPages));
        if (!in_array($page, $allPages)) {
            return $this->notFound();
        }
        return view("pages.{$page}");
    }

    public function showVariation($page, $variation)
    {
        if (!isset($this->validPages[$page]) || !in_array($variation, $this->validPages[$page])) {
            return $this->notFound();
        }

        return view("pages.{$variation}");
    }

    public function contact(Request $request)
{
    if ($request->isMethod('post')) {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {

            Mail::raw(
                "New Contact Form Submission\n\n" .
                "Name: {$request->name}\n" .
                "Email: {$request->email}\n\n" .
                "Message:\n{$request->message}",
                function ($mail) use ($request) {

                    $mail->to('info@elitewave360.in')
                         ->subject('New Contact Form Submission')
                         ->replyTo($request->email, $request->name);

                }
            );

            return redirect()->route('contact')
                ->with('success', 'Message sent successfully!');

        } catch (\Exception $e) {

            return redirect()->back()
                ->with('error', 'Email could not be sent. ' . $e->getMessage())
                ->withInput();

        }
    }

    return view('pages.contact');
}

    public function newsletter(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email|max:255',
    ], [
        'email.required' => 'Please enter your email address.',
        'email.email' => 'Please enter a valid email address.',
        'email.max' => 'Your email may not exceed 255 characters.',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput()
            ->with('newsletter_error', true);
    }

    $email = $request->email;

    try {

        Mail::raw(
            "New Newsletter Subscription\n\n" .
            "Email: {$email}",
            function ($mail) use ($email) {

                $mail->to('info@elitewave360.in')
                     ->subject('New Newsletter Subscriber')
                     ->replyTo($email);

            }
        );

        return redirect()->back()
            ->with('success', 'Thank you for subscribing!')
            ->with('newsletter_success', true);

    } catch (\Exception $e) {

        return redirect()->back()
            ->with('error', 'Newsletter subscription failed. ' . $e->getMessage())
            ->withInput()
            ->with('newsletter_error', true);
    }
}
    public function quoteSubmit(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:50',
        'departure' => 'required|string|max:255',
        'delivery_city' => 'required|string|max:255',
        'weight' => 'nullable|string|max:100',
        'height' => 'nullable|string|max:100',
        'message' => 'nullable|string|max:5000',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput()
            ->with('quote_error', true);
    }

    try {

        Mail::raw(
            "New Quote Request\n\n" .
            "Email: {$request->email}\n" .
            "Phone: {$request->phone}\n" .
            "Departure: {$request->departure}\n" .
            "Delivery City: {$request->delivery_city}\n" .
            "Weight: {$request->weight}\n" .
            "Height: {$request->height}\n\n" .
            "Message:\n{$request->message}",
            function ($mail) use ($request) {

                $mail->to('info@elitewave360.in')
                     ->subject('New Quote Request')
                     ->replyTo($request->email);

            }
        );

        return redirect()->back()
            ->with('success', 'Your quote request has been submitted successfully!')
            ->with('quote_success', true);

    } catch (\Exception $e) {

        return redirect()->back()
            ->with('error', 'Email could not be sent. ' . $e->getMessage())
            ->withInput()
            ->with('quote_error', true);
    }
}


    public function notFound()
    {
        return response()->view('pages.404', [], 404);
    }
}
