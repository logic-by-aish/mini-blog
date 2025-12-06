<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        $tags = Tag::all();

        $blogs = [
            [
                'title' => 'Getting Started with Laravel 11',
                'short_description' => 'A comprehensive guide to starting your journey with Laravel 11, the latest version of the popular PHP framework.',
                'content' => "Laravel 11 brings exciting new features and improvements to the beloved PHP framework. In this guide, we'll walk through the basics of setting up a new Laravel project and explore its key features.\n\nLaravel has always been known for its elegant syntax and developer-friendly approach. With version 11, the team has focused on improving performance and adding new tools that make development even more enjoyable.\n\nKey topics we'll cover:\n- Installation and setup\n- Directory structure\n- Routing basics\n- Controllers and views\n- Database migrations\n\nWhether you're new to Laravel or upgrading from a previous version, this guide will help you get started quickly.",
                'status' => 'published',
            ],
            [
                'title' => '10 Tips for Better Code Organization',
                'short_description' => 'Learn how to organize your code effectively for better maintainability and collaboration with your team.',
                'content' => "Good code organization is essential for any successful project. Here are 10 tips to help you write cleaner, more maintainable code.\n\n1. Follow naming conventions\n2. Use meaningful variable names\n3. Keep functions small and focused\n4. Write documentation\n5. Use version control effectively\n6. Implement proper error handling\n7. Follow the DRY principle\n8. Write tests\n9. Use consistent formatting\n10. Review and refactor regularly\n\nImplementing these practices will make your codebase easier to maintain and collaborate on.",
                'status' => 'published',
            ],
            [
                'title' => 'Understanding RESTful APIs',
                'short_description' => 'A deep dive into RESTful API design principles and best practices for building scalable web services.',
                'content' => "REST (Representational State Transfer) is an architectural style for designing networked applications. Understanding REST principles is crucial for modern web development.\n\nIn this article, we'll explore:\n- What makes an API RESTful\n- HTTP methods and their purposes\n- Resource naming conventions\n- Status codes and their meanings\n- Authentication strategies\n- Versioning your API\n\nBy the end of this guide, you'll have a solid understanding of how to design and implement RESTful APIs.",
                'status' => 'published',
            ],
            [
                'title' => 'Healthy Breakfast Ideas for Busy Mornings',
                'short_description' => 'Quick and nutritious breakfast recipes that you can prepare in under 15 minutes.',
                'content' => "Starting your day with a healthy breakfast doesn't have to be time-consuming. Here are some quick recipes for busy mornings.\n\n1. Overnight Oats - Prepare the night before\n2. Smoothie Bowls - Blend and enjoy\n3. Avocado Toast - Simple and nutritious\n4. Greek Yogurt Parfait - Layer and go\n5. Egg Muffins - Batch cook on weekends\n\nEach of these recipes takes minimal preparation time and provides the energy you need to start your day right.",
                'status' => 'published',
            ],
            [
                'title' => 'Top Travel Destinations for 2024',
                'short_description' => 'Explore the most exciting travel destinations to add to your bucket list this year.',
                'content' => "2024 is the perfect year to explore new destinations. From hidden gems to popular hotspots, here are our top picks.\n\n1. Japan - Experience the cherry blossom season\n2. Portugal - Beautiful beaches and historic cities\n3. New Zealand - Adventure sports paradise\n4. Morocco - Rich culture and stunning architecture\n5. Iceland - Northern lights and natural wonders\n\nEach destination offers unique experiences and unforgettable memories. Start planning your next adventure today!",
                'status' => 'published',
            ],
            [
                'title' => 'Introduction to Machine Learning',
                'short_description' => 'A beginner-friendly introduction to machine learning concepts and applications.',
                'content' => "Machine learning is transforming industries across the globe. This introduction will help you understand the basics.\n\nWhat is Machine Learning?\nMachine learning is a subset of artificial intelligence that enables systems to learn and improve from experience without being explicitly programmed.\n\nTypes of Machine Learning:\n- Supervised Learning\n- Unsupervised Learning\n- Reinforcement Learning\n\nApplications include recommendation systems, image recognition, natural language processing, and more. The possibilities are endless!",
                'status' => 'published',
            ],
            [
                'title' => 'Home Office Setup Guide',
                'short_description' => 'Create the perfect home office setup for maximum productivity and comfort.',
                'content' => "Working from home has become the new normal for many. Here's how to set up an efficient home office.\n\nEssential Elements:\n- Ergonomic desk and chair\n- Good lighting (natural and artificial)\n- Dual monitors for productivity\n- Noise-canceling headphones\n- Plants for a calming atmosphere\n\nOrganization Tips:\n- Keep your desk clutter-free\n- Use cable management solutions\n- Have dedicated storage for supplies\n\nA well-designed home office can significantly boost your productivity and well-being.",
                'status' => 'published',
            ],
            [
                'title' => 'Building Responsive Websites with CSS Grid',
                'short_description' => 'Master CSS Grid to create beautiful, responsive layouts without the complexity.',
                'content' => "CSS Grid has revolutionized web layout design. Learn how to create responsive layouts with ease.\n\nBasic Concepts:\n- Grid container and grid items\n- Defining rows and columns\n- Grid gaps and alignment\n- Grid areas for complex layouts\n\nResponsive Techniques:\n- Using fr units\n- minmax() function\n- auto-fit and auto-fill\n- Media queries with grid\n\nWith CSS Grid, you can create complex layouts that adapt beautifully to any screen size.",
                'status' => 'published',
            ],
            [
                'title' => 'The Art of Effective Communication',
                'short_description' => 'Improve your communication skills for better personal and professional relationships.',
                'content' => "Effective communication is a skill that can be learned and improved. Here's how to become a better communicator.\n\nKey Principles:\n- Active listening\n- Clear and concise messaging\n- Non-verbal communication awareness\n- Empathy and understanding\n- Asking the right questions\n\nWhether in meetings, presentations, or casual conversations, these skills will help you connect better with others.",
                'status' => 'published',
            ],
            [
                'title' => 'Beginner\'s Guide to Meditation',
                'short_description' => 'Start your meditation journey with these simple techniques for stress relief and mental clarity.',
                'content' => "Meditation offers numerous benefits for mental and physical health. Here's how to get started.\n\nGetting Started:\n1. Find a quiet space\n2. Set a timer (start with 5 minutes)\n3. Sit comfortably\n4. Focus on your breath\n5. Let thoughts pass without judgment\n\nTypes of Meditation:\n- Mindfulness meditation\n- Guided meditation\n- Body scan meditation\n- Loving-kindness meditation\n\nConsistency is key. Even a few minutes daily can make a significant difference.",
                'status' => 'published',
            ],
            [
                'title' => 'Database Optimization Strategies',
                'short_description' => 'Learn how to optimize your database for better performance and scalability.',
                'content' => "Database optimization is crucial for application performance. Here are key strategies to implement.\n\nOptimization Techniques:\n- Proper indexing\n- Query optimization\n- Connection pooling\n- Caching strategies\n- Data normalization\n\nMonitoring and Analysis:\n- Slow query logs\n- Performance metrics\n- Regular maintenance\n\nImplementing these strategies will ensure your database handles growth efficiently.",
                'status' => 'draft',
            ],
            [
                'title' => 'Financial Planning for Beginners',
                'short_description' => 'Essential financial planning tips for building a secure financial future.',
                'content' => "Taking control of your finances starts with a solid plan. Here are the basics to get you started.\n\nFoundational Steps:\n1. Create a budget\n2. Build an emergency fund\n3. Pay off high-interest debt\n4. Start investing early\n5. Plan for retirement\n\nRemember: Financial planning is a marathon, not a sprint. Start small and stay consistent.",
                'status' => 'draft',
            ],
            [
                'title' => 'Introduction to Docker Containers',
                'short_description' => 'Get started with Docker and learn how containerization can simplify your development workflow.',
                'content' => "Docker has become essential for modern software development. Learn the basics here.\n\nWhat is Docker?\nDocker is a platform for developing, shipping, and running applications in containers.\n\nKey Concepts:\n- Images and containers\n- Dockerfile basics\n- Docker Compose\n- Volume management\n- Networking\n\nBenefits:\n- Consistent environments\n- Easy deployment\n- Resource efficiency\n- Scalability\n\nStart containerizing your applications today!",
                'status' => 'published',
            ],
            [
                'title' => 'Sustainable Living Tips',
                'short_description' => 'Simple ways to reduce your environmental footprint and live more sustainably.',
                'content' => "Making sustainable choices doesn't have to be difficult. Here are practical tips for everyday life.\n\nEasy Changes:\n- Reduce single-use plastics\n- Choose reusable products\n- Conserve water and energy\n- Support local businesses\n- Compost food waste\n\nBigger Steps:\n- Switch to renewable energy\n- Choose sustainable transportation\n- Buy second-hand when possible\n\nEvery small action contributes to a healthier planet.",
                'status' => 'published',
            ],
            [
                'title' => 'The Future of Remote Work',
                'short_description' => 'Exploring trends and predictions for the future of remote and hybrid work environments.',
                'content' => "Remote work is here to stay. Let's explore what the future holds.\n\nEmerging Trends:\n- Hybrid work models\n- Virtual reality meetings\n- Asynchronous communication\n- Digital nomad culture\n- Focus on work-life balance\n\nChallenges and Solutions:\n- Maintaining company culture\n- Collaboration tools\n- Mental health support\n- Cybersecurity considerations\n\nOrganizations that adapt to these changes will thrive in the new work landscape.",
                'status' => 'draft',
            ],
            [
                'title' => 'Photography Tips for Beginners',
                'short_description' => 'Essential photography techniques to take your photos from amateur to amazing.',
                'content' => "Great photography is about more than expensive equipment. Here are tips for beginners.\n\nFundamentals:\n- Understanding exposure (aperture, shutter speed, ISO)\n- Composition rules (rule of thirds, leading lines)\n- Using natural light\n- Post-processing basics\n\nPractice Ideas:\n- Daily photo challenges\n- Explore different genres\n- Study the work of professionals\n- Join photography communities\n\nThe best camera is the one you have with you. Start shooting!",
                'status' => 'published',
            ],
        ];

        foreach ($blogs as $index => $blogData) {
            $blog = Blog::create([
                'title' => $blogData['title'],
                'slug' => Str::slug($blogData['title']),
                'category_id' => $categories->random()->id,
                'short_description' => $blogData['short_description'],
                'content' => $blogData['content'],
                'status' => $blogData['status'],
                'created_at' => now()->subDays(rand(1, 30)),
            ]);

            // Attach random tags (2-4 tags per blog)
            $blog->tags()->attach(
                $tags->random(rand(2, 4))->pluck('id')->toArray()
            );
        }
    }
}
