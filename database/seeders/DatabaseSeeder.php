<?php

namespace Database\Seeders;

use App\Models\ServiceProvider;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@test.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        // Create a regular user
        User::create([
            'name'     => 'John Doe',
            'email'    => 'user@test.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        // Seed Team Members
        $team = [
            ['name' => 'Sarah Mitchell', 'role' => 'Chief Executive Officer', 'bio' => 'Sarah brings over 15 years of experience in service industry management and community development. Her vision drives Grand Service forward.', 'email' => 'sarah@grandservice.com', 'linkedin' => 'https://linkedin.com', 'sort_order' => 1],
            ['name' => 'Marcus Johnson', 'role' => 'Head of Operations', 'bio' => 'Marcus oversees all operational aspects ensuring service providers meet our quality standards and community needs.', 'email' => 'marcus@grandservice.com', 'linkedin' => 'https://linkedin.com', 'sort_order' => 2],
            ['name' => 'Amina Osei', 'role' => 'Provider Relations Lead', 'bio' => 'Amina builds and maintains relationships with our growing network of service providers across all regions.', 'email' => 'amina@grandservice.com', 'linkedin' => 'https://linkedin.com', 'sort_order' => 3],
            ['name' => 'David Kamau', 'role' => 'Technology Director', 'bio' => 'David leads our technology initiatives ensuring the platform remains cutting-edge and user-friendly.', 'email' => 'david@grandservice.com', 'linkedin' => 'https://linkedin.com', 'sort_order' => 4],
            ['name' => 'Grace Wanjiku', 'role' => 'Marketing Manager', 'bio' => 'Grace crafts compelling stories about our service providers, helping them reach more customers in their communities.', 'email' => 'grace@grandservice.com', 'twitter' => 'https://twitter.com', 'sort_order' => 5],
            ['name' => 'Peter Otieno', 'role' => 'Customer Success Manager', 'bio' => 'Peter ensures both providers and users have exceptional experiences on our platform every day.', 'email' => 'peter@grandservice.com', 'sort_order' => 6],
        ];

        foreach ($team as $member) {
            TeamMember::create(array_merge($member, ['is_active' => true]));
        }

        // Seed Service Providers
        $providers = [
            [
                'name' => 'BrightStar Legal Associates',
                'category' => 'Legal Services',
                'location' => 'Nairobi, Kenya',
                'address' => 'Upper Hill, Nairobi',
                'description' => 'A premier legal firm specializing in corporate law, real estate transactions, and civil litigation. Our seasoned attorneys are dedicated to delivering tailored legal solutions.',
                'phone' => '+254 700 100 200',
                'email' => 'info@brightstar-legal.co.ke',
                'website' => 'https://brightstar-legal.co.ke',
                'latitude' => -1.2921,
                'longitude' => 36.8219,
                'opening_time' => '08:00',
                'closing_time' => '17:00',
                'working_days' => ['Monday','Tuesday','Wednesday','Thursday','Friday'],
                'is_active' => true,
                'is_featured' => true,
                'rating' => 5,
            ],
            [
                'name' => 'MediCare Plus Clinic',
                'category' => 'Healthcare',
                'location' => 'Mombasa, Kenya',
                'address' => 'Nyali, Mombasa',
                'description' => 'Comprehensive healthcare services including general practice, specialist consultations, diagnostics, and preventive care. We make quality healthcare accessible.',
                'phone' => '+254 711 200 300',
                'email' => 'hello@medicareplus.co.ke',
                'website' => 'https://medicareplus.co.ke',
                'latitude' => -4.0435,
                'longitude' => 39.6682,
                'opening_time' => '07:00',
                'closing_time' => '20:00',
                'working_days' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'],
                'is_active' => true,
                'is_featured' => true,
                'rating' => 5,
            ],
            [
                'name' => 'Swift Plumbing & Construction',
                'category' => 'Plumbing & Construction',
                'location' => 'Kisumu, Kenya',
                'address' => 'Milimani Estate, Kisumu',
                'description' => 'Professional plumbing installation, maintenance, and emergency repairs. Also offering construction consultancy and project management services.',
                'phone' => '+254 722 300 400',
                'email' => 'swift@plumbing.co.ke',
                'latitude' => -0.0917,
                'longitude' => 34.7679,
                'opening_time' => '07:30',
                'closing_time' => '18:00',
                'working_days' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'],
                'is_active' => true,
                'is_featured' => false,
                'rating' => 4,
            ],
            [
                'name' => 'Apex Financial Advisors',
                'category' => 'Financial Services',
                'location' => 'Nairobi, Kenya',
                'address' => 'Westlands, Nairobi',
                'description' => 'Expert financial planning, investment advisory, tax consultation, and wealth management services. We help you build and protect your financial future.',
                'phone' => '+254 733 400 500',
                'email' => 'contact@apexfinancial.co.ke',
                'website' => 'https://apexfinancial.co.ke',
                'latitude' => -1.2681,
                'longitude' => 36.8116,
                'opening_time' => '09:00',
                'closing_time' => '17:00',
                'working_days' => ['Monday','Tuesday','Wednesday','Thursday','Friday'],
                'is_active' => true,
                'is_featured' => true,
                'rating' => 4,
            ],
            [
                'name' => 'EduBridge Tutoring Center',
                'category' => 'Education',
                'location' => 'Nakuru, Kenya',
                'address' => 'Central Business District, Nakuru',
                'description' => 'Personalised tutoring for primary, secondary, and tertiary students. Specializing in STEM subjects and exam preparation with proven results.',
                'phone' => '+254 744 500 600',
                'email' => 'learn@edubridge.co.ke',
                'latitude' => -0.3031,
                'longitude' => 36.0800,
                'opening_time' => '08:00',
                'closing_time' => '20:00',
                'working_days' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'],
                'is_active' => true,
                'is_featured' => false,
                'rating' => 5,
            ],
            [
                'name' => 'GreenThumb Landscaping',
                'category' => 'Landscaping & Gardening',
                'location' => 'Karen, Nairobi',
                'address' => 'Karen Shopping Centre Area',
                'description' => 'Premium landscaping design, garden maintenance, irrigation systems, and outdoor living space transformation. We bring your dream garden to life.',
                'phone' => '+254 755 600 700',
                'email' => 'grow@greenthumb.co.ke',
                'latitude' => -1.3517,
                'longitude' => 36.7176,
                'opening_time' => '07:00',
                'closing_time' => '17:00',
                'working_days' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'],
                'is_active' => true,
                'is_featured' => true,
                'rating' => 4,
            ],
            [
                'name' => 'TechFix IT Solutions',
                'category' => 'IT & Technology',
                'location' => 'Thika, Kenya',
                'address' => 'Thika Town',
                'description' => 'Computer repairs, network setup, cybersecurity consulting, software development, and IT support for businesses and individuals.',
                'phone' => '+254 766 700 800',
                'email' => 'support@techfix.co.ke',
                'website' => 'https://techfix.co.ke',
                'latitude' => -1.0332,
                'longitude' => 37.0693,
                'opening_time' => '08:00',
                'closing_time' => '18:00',
                'working_days' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'],
                'is_active' => true,
                'is_featured' => false,
                'rating' => 4,
            ],
            [
                'name' => 'Serenity Wellness Spa',
                'category' => 'Wellness & Beauty',
                'location' => 'Diani, Kenya',
                'address' => 'Diani Beach Road',
                'description' => 'Holistic wellness treatments including massage therapy, aromatherapy, beauty treatments, and mindfulness sessions in a serene coastal setting.',
                'phone' => '+254 777 800 900',
                'email' => 'relax@serenityspa.co.ke',
                'latitude' => -4.3231,
                'longitude' => 39.5755,
                'opening_time' => '09:00',
                'closing_time' => '21:00',
                'working_days' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'],
                'is_active' => true,
                'is_featured' => true,
                'rating' => 5,
            ],
        ];

        foreach ($providers as $provider) {
            ServiceProvider::create($provider);
        }
    }
}
