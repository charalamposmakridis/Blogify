<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Static categorie names
     */
    public function run(): void
    {
        //All the categories
        $categories=[
            'Technology',
            'Artificial Intelligence',
            'Software Development',
            'Cybersecurity',
            'Startups',
            'Business',
            'Entrepreneurship',
            'Marketing',
            'Finance',
            'Investing',
            'Cryptocurrency',
            'Economics',
            'Politics',
            'Geopolitics',
            'Psychology',
            'Personal Development',
            'Philosophy',
            'Science',
            'Education',
            'Career & Work',
            'Productivity',
            'Innovation',
            'Leadership & Management',
            'Real Estate',
            'Personal Finance',
            'Health & Wellness',
            'Environment & Sustainability',
            'Society & Culture',
            'History',
            'Media & Communication',
        ];

        // Passes through the categories table
        foreach ($categories as $category){
            // For every record searches the table
            // If the category exists give it to the user
            // If the category doesn't exist create the category name and slug
            Category::firstOrCreate([
               'name'=>$category,
               // Calls the helper function Str::slug() to create the category slug
               'slug'=> Str::slug($category)
            ]);
        }
    }
}
