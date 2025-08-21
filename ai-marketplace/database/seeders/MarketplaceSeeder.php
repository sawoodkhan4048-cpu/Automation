<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Seller;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class MarketplaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@admin.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
            'is_verified' => true,
        ]);

        // Create sample sellers
        $seller1 = User::create([
            'first_name' => 'John',
            'last_name' => 'Developer',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'is_verified' => true,
        ]);

        $seller2 = User::create([
            'first_name' => 'Sarah',
            'last_name' => 'Automation',
            'email' => 'sarah@example.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'is_verified' => true,
        ]);

        $seller3 = User::create([
            'first_name' => 'Mike',
            'last_name' => 'Coder',
            'email' => 'mike@example.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'is_verified' => true,
        ]);

        // Create seller profiles
        Seller::create([
            'user_id' => $seller1->id,
            'bio' => 'Expert n8n developer with 5+ years of experience in workflow automation. Specialized in complex integrations and custom workflows.',
            'address' => '123 Tech Street',
            'city' => 'San Francisco',
            'country' => 'USA',
            'phone' => '+1-555-0123',
            'software_expertise' => ['n8n', 'make.com'],
            'experience' => '5+ years of experience in workflow automation, specializing in n8n and Make.com integrations. Built over 100 workflows for various industries.',
            'available_time_start' => '09:00',
            'available_time_end' => '17:00',
            'timezone' => 'America/Los_Angeles',
            'hourly_rate' => 75.00,
            'is_available' => true,
        ]);

        Seller::create([
            'user_id' => $seller2->id,
            'bio' => 'AI automation specialist focusing on AI agents and intelligent workflow design. Passionate about making AI accessible to businesses.',
            'address' => '456 AI Avenue',
            'city' => 'New York',
            'country' => 'USA',
            'phone' => '+1-555-0456',
            'software_expertise' => ['ai_agents', 'make.com'],
            'experience' => '3+ years specializing in AI agent development and Make.com automation. Created intelligent workflows for e-commerce and customer service.',
            'available_time_start' => '08:00',
            'available_time_end' => '18:00',
            'timezone' => 'America/New_York',
            'hourly_rate' => 85.00,
            'is_available' => true,
        ]);

        Seller::create([
            'user_id' => $seller3->id,
            'bio' => 'Full-stack developer with expertise in custom automation solutions. Building scalable systems for enterprise clients.',
            'address' => '789 Code Road',
            'city' => 'London',
            'country' => 'UK',
            'phone' => '+44-20-7946-0958',
            'software_expertise' => ['coding', 'ai_agents'],
            'experience' => '7+ years in software development with focus on automation and AI. Built custom solutions for Fortune 500 companies.',
            'available_time_start' => '10:00',
            'available_time_end' => '19:00',
            'timezone' => 'Europe/London',
            'hourly_rate' => 90.00,
            'is_available' => true,
        ]);

        // Create sample products
        Product::create([
            'seller_id' => 1,
            'title' => 'Advanced n8n E-commerce Workflow',
            'description' => 'Complete e-commerce automation workflow including order processing, inventory management, and customer notifications. Features webhook integration and error handling.',
            'price' => 149.99,
            'software_type' => 'n8n',
            'file_path' => 'products/sample_n8n_workflow.json',
            'tags' => ['e-commerce', 'automation', 'inventory', 'notifications'],
            'is_active' => true,
            'rating' => 4.8,
            'reviews_count' => 12,
        ]);

        Product::create([
            'seller_id' => 1,
            'title' => 'Make.com CRM Integration Template',
            'description' => 'Professional CRM integration template for Make.com. Connects multiple CRM platforms with automated lead scoring and follow-up sequences.',
            'price' => 89.99,
            'software_type' => 'make.com',
            'file_path' => 'products/sample_make_crm.json',
            'tags' => ['crm', 'integration', 'lead-scoring', 'automation'],
            'is_active' => true,
            'rating' => 4.6,
            'reviews_count' => 8,
        ]);

        Product::create([
            'seller_id' => 2,
            'title' => 'AI Customer Service Agent',
            'description' => 'Intelligent AI agent for customer service automation. Handles common inquiries, ticket routing, and provides 24/7 support.',
            'price' => 199.99,
            'software_type' => 'ai_agents',
            'file_path' => 'products/sample_ai_agent.json',
            'tags' => ['ai', 'customer-service', 'automation', '24-7'],
            'is_active' => true,
            'rating' => 4.9,
            'reviews_count' => 15,
        ]);

        Product::create([
            'seller_id' => 2,
            'title' => 'Make.com Social Media Automation',
            'description' => 'Comprehensive social media automation workflow for Make.com. Manages posting schedules, engagement tracking, and content distribution.',
            'price' => 79.99,
            'software_type' => 'make.com',
            'file_path' => 'products/sample_social_media.json',
            'tags' => ['social-media', 'automation', 'scheduling', 'analytics'],
            'is_active' => true,
            'rating' => 4.7,
            'reviews_count' => 11,
        ]);

        Product::create([
            'seller_id' => 3,
            'title' => 'Custom Python Automation Framework',
            'description' => 'Professional Python framework for building custom automation solutions. Includes testing suite, error handling, and deployment scripts.',
            'price' => 299.99,
            'software_type' => 'coding',
            'file_path' => 'products/sample_python_framework.json',
            'tags' => ['python', 'framework', 'automation', 'testing'],
            'is_active' => true,
            'rating' => 4.9,
            'reviews_count' => 18,
        ]);

        Product::create([
            'seller_id' => 3,
            'title' => 'AI Data Processing Pipeline',
            'description' => 'Advanced AI-powered data processing pipeline with machine learning capabilities. Handles data cleaning, transformation, and analysis.',
            'price' => 249.99,
            'software_type' => 'ai_agents',
            'file_path' => 'products/sample_ai_pipeline.json',
            'tags' => ['ai', 'data-processing', 'machine-learning', 'analytics'],
            'is_active' => true,
            'rating' => 4.8,
            'reviews_count' => 14,
        ]);

        // Create sample buyer
        User::create([
            'first_name' => 'Demo',
            'last_name' => 'Buyer',
            'email' => 'buyer@example.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'is_verified' => true,
        ]);

        $this->command->info('Marketplace sample data seeded successfully!');
        $this->command->info('Admin credentials: admin@admin.com / 123456');
        $this->command->info('Seller credentials: john@example.com / password');
        $this->command->info('Buyer credentials: buyer@example.com / password');
    }
}
