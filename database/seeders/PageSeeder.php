<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        Admin::create([
            'name' => 'Admin',
            'email' => 'admin@rajsecurityservices.com',
            'password' => Hash::make('password123'), // Change this!
        ]);

        // Create home page
        Page::create([
            'title' => 'Home',
            'slug' => 'home',
            'content' => '
                <div class="hero-section text-center py-5 bg-primary text-white mb-5">
                    <div class="container">
                        <h1 class="display-4 mb-4">Professional Security Services</h1>
                        <p class="lead">At Raj Security Services, we take pride in providing top-notch security solutions tailored to meet your needs.</p>
                        <a href="#services" class="btn btn-light btn-lg">Our Services</a>
                    </div>
                </div>
                
                <div class="container">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <h3>About Us</h3>
                            <p>With a commitment to safety, reliability, and professionalism, we ensure that your business, home, and events are well-protected. Our team of highly trained security personnel is dedicated to delivering 24/7 protection, maintaining vigilance, and ensuring peace of mind for our clients.</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <h3>Our Services</h3>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>Corporate Security</li>
                                <li><i class="fas fa-check text-success me-2"></i>Industrial Protection</li>
                                <li><i class="fas fa-check text-success me-2"></i>Event Security</li>
                                <li><i class="fas fa-check text-success me-2"></i>Personal Bodyguard Services</li>
                            </ul>
                        </div>
                    </div>
                </div>
            ',
            'meta_description' => 'Professional security services providing corporate security, industrial protection, event security, and personal bodyguard services.',
            'meta_keywords' => 'security services, corporate security, event security, bodyguard, protection services',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        // Create About Us page
        Page::create([
            'title' => 'About Us',
            'slug' => 'about-us',
            'content' => '
                <div class="container">
                    <h1>About Raj Security Services</h1>
                    <p>Established and operational since 2006, Raj Security Services has been a trusted name in providing comprehensive security solutions.</p>
                    
                    <h3>Our Mission</h3>
                    <p>We believe in excellence, trust, and integrity, making us a preferred security partner for businesses and individuals. When you choose Raj Security Services, you choose safety, efficiency, and expertise.</p>
                    
                    <h3>Why Choose Us?</h3>
                    <ul>
                        <li>Established and Operational since 2006</li>
                        <li>Highly trained security personnel</li>
                        <li>24/7 protection services</li>
                        <li>Commitment to safety, reliability, and professionalism</li>
                    </ul>
                    
                    <blockquote class="blockquote text-center">
                        <p class="mb-0">"A better source of protection for a better tomorrow"</p>
                    </blockquote>
                </div>
            ',
            'meta_description' => 'Learn about Raj Security Services - established since 2006, providing professional security solutions with commitment to excellence.',
            'meta_keywords' => 'about raj security, security company, professional security, established 2006',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // Add more pages as needed...
    }
}
