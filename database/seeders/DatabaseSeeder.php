<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\ServiceItem;
use App\Models\Testimonial;
use App\Models\Type;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User']
        );

        $categoryNames = [
            'Growth Strategy',
            'Creative Production',
            'Performance Marketing',
        ];

        foreach ($categoryNames as $categoryName) {
            Category::firstOrCreate(['name' => $categoryName]);
        }

        $categories = Category::all();

        $services = [
            [
                'name' => 'Video Editing',
                'slug' => 'video-editing',
                'icon' => 'fas fa-video',
                'short_description' => 'Sharp, scroll-stopping edits built for brands that need stronger storytelling on every platform.',
                'heading' => 'High-converting video content that keeps attention moving.',
            ],
            [
                'name' => 'Digital Marketing',
                'slug' => 'digital-marketing',
                'icon' => 'fas fa-bullhorn',
                'short_description' => 'Campaign systems designed to turn traffic into leads, sales, and sustainable brand demand.',
                'heading' => 'Growth campaigns backed by strategy, testing, and performance data.',
            ],
            [
                'name' => 'Social Media Growth',
                'slug' => 'social-media-growth',
                'icon' => 'fas fa-hashtag',
                'short_description' => 'Content systems that help brands stay relevant, consistent, and conversion-ready across channels.',
                'heading' => 'Social content plans built to grow communities and revenue together.',
            ],
            [
                'name' => 'Data Analytics',
                'slug' => 'data-analytics',
                'icon' => 'fas fa-chart-line',
                'short_description' => 'Actionable dashboards and insights that reveal what is working and where to optimize next.',
                'heading' => 'Smarter decisions powered by measurable performance signals.',
            ],
            [
                'name' => 'Brand Strategy',
                'slug' => 'brand-strategy',
                'icon' => 'fas fa-lightbulb',
                'short_description' => 'Positioning and messaging frameworks that align your offer with customer intent and market demand.',
                'heading' => 'Clear brand direction for stronger recognition and better conversions.',
            ],
            [
                'name' => 'UX & Web Design',
                'slug' => 'ux-web-design',
                'icon' => 'fas fa-laptop-code',
                'short_description' => 'User-centered experiences that look polished, load fast, and support real business goals.',
                'heading' => 'Modern digital experiences that convert attention into action.',
            ],
        ];

        $serviceItemsBySlug = [
            'video-editing' => [
                ['tag' => 'Pre-production', 'name' => 'Creative direction', 'description' => 'We shape the story, tone, and visual flow before a single cut is made so your content feels intentional and on-brand.', 'sort_order' => 1],
                ['tag' => 'Production', 'name' => 'Editing & motion', 'description' => 'From pacing to transitions, every frame is refined to improve retention, clarity, and emotional impact.', 'sort_order' => 2],
                ['tag' => 'Optimization', 'name' => 'Platform delivery', 'description' => 'We prepare edited assets for each platform with the right format, aspect ratio, and CTA structure.', 'sort_order' => 3],
            ],
            'digital-marketing' => [
                ['tag' => 'Strategy', 'name' => 'Audience targeting', 'description' => 'We define the right segments and positioning to help your message reach the people most likely to act.', 'sort_order' => 1],
                ['tag' => 'Execution', 'name' => 'Performance campaigns', 'description' => 'Launch funnels, tracking, and media plans built to generate quality leads and measurable growth.', 'sort_order' => 2],
                ['tag' => 'Reporting', 'name' => 'Optimization loops', 'description' => 'We test ideas quickly, interpret results, and refine campaigns so your budget works harder over time.', 'sort_order' => 3],
            ],
            'social-media-growth' => [
                ['tag' => 'Planning', 'name' => 'Content calendar', 'description' => 'A repeatable publishing plan aligns your message with your audience behavior and sales goals.', 'sort_order' => 1],
                ['tag' => 'Creative', 'name' => 'Short-form content', 'description' => 'We craft platform-native content that makes your brand feel active, relatable, and memorable.', 'sort_order' => 2],
                ['tag' => 'Growth', 'name' => 'Community systems', 'description' => 'We help you build stronger engagement, faster replies, and more consistent brand momentum.', 'sort_order' => 3],
            ],
            'data-analytics' => [
                ['tag' => 'Tracking', 'name' => 'Analytics setup', 'description' => 'We connect your data sources so the right KPIs are visible, accurate, and easy to act on.', 'sort_order' => 1],
                ['tag' => 'Insights', 'name' => 'Performance reviews', 'description' => 'We translate the metrics into clear recommendations around funnel health, conversion quality, and campaign focus.', 'sort_order' => 2],
                ['tag' => 'Forecasting', 'name' => 'Decision dashboards', 'description' => 'We simplify reporting so teams can see trends early and make better strategic choices with confidence.', 'sort_order' => 3],
            ],
            'brand-strategy' => [
                ['tag' => 'Discovery', 'name' => 'Positioning', 'description' => 'We clarify what sets your business apart and how to communicate it so buyers instantly understand the value.', 'sort_order' => 1],
                ['tag' => 'Messaging', 'name' => 'Offer & value ladder', 'description' => 'We align your offer, content, and call-to-action steps so the message moves people forward naturally.', 'sort_order' => 2],
                ['tag' => 'Activation', 'name' => 'Brand rollout', 'description' => 'We turn strategy into practical creative systems and instructions that the whole team can use.', 'sort_order' => 3],
            ],
            'ux-web-design' => [
                ['tag' => 'Research', 'name' => 'User journeys', 'description' => 'We map how visitors move through your site so friction points are removed before launch.', 'sort_order' => 1],
                ['tag' => 'Design', 'name' => 'Interface systems', 'description' => 'We create crisp layouts, clear hierarchies, and interactive patterns that improve trust and action.', 'sort_order' => 2],
                ['tag' => 'Delivery', 'name' => 'Landing page builds', 'description' => 'We turn validated designs into responsive pages designed to convert with better clarity and speed.', 'sort_order' => 3],
            ],
        ];

        foreach ($services as $serviceData) {
            $service = Service::updateOrCreate(
                ['slug' => $serviceData['slug']],
                [
                    'icon' => $serviceData['icon'],
                    'name' => $serviceData['name'],
                    'short_description' => $serviceData['short_description'],
                    'heading' => $serviceData['heading'],
                    'status' => true,
                ]
            );

            foreach ($serviceItemsBySlug[$serviceData['slug']] as $index => $itemData) {
                ServiceItem::updateOrCreate(
                    [
                        'service_id' => $service->id,
                        'name' => $itemData['name'],
                    ],
                    [
                        'tag' => $itemData['tag'],
                        'description' => $itemData['description'],
                        'image' => null,
                        'sort_order' => $itemData['sort_order'],
                        'status' => true,
                    ]
                );
            }
        }

        $blogPosts = [
            [
                'title' => 'How short-form video increases qualified leads in under 30 days',
                'slug' => 'short-form-video-increases-qualified-leads',
                'category' => 'Growth Strategy',
                'description' => 'The fastest-growing brands are not just creating more content; they are building a system that turns attention into action. In this article we break down how short-form video can support lead generation without overwhelming your team.',
            ],
            [
                'title' => 'Three markers of a marketing funnel that is actually converting',
                'slug' => 'three-markers-of-a-converting-funnel',
                'category' => 'Performance Marketing',
                'description' => 'A strong funnel is not only about getting traffic. It is about retention, clarity, and the stage-by-stage experience that turns curiosity into trust.',
            ],
            [
                'title' => 'Why consistent brand storytelling wins over one-off campaigns',
                'slug' => 'why-consistent-brand-storytelling-wins',
                'category' => 'Creative Production',
                'description' => 'People remember how you made them feel long before they remember the exact offer. Consistent storytelling creates familiarity, trust, and better conversion outcomes over time.',
            ],
            [
                'title' => 'The analytics dashboard every growing business should review weekly',
                'slug' => 'analytics-dashboard-every-growing-business-should-review',
                'category' => 'Growth Strategy',
                'description' => 'Without a simple dashboard, growth can feel noisy and directionless. We outline the signals that matter most when deciding where to invest more attention.',
            ],
            [
                'title' => 'Building a social presence that feels premium, not pushy',
                'slug' => 'social-presence-that-feels-premium-not-pushy',
                'category' => 'Creative Production',
                'description' => 'Premium brand presence is built through clarity, trust, and intention. Social channels work best when the message feels considered and aligned with customer needs.',
            ],
            [
                'title' => 'How modern businesses use design to reduce friction before a sale',
                'slug' => 'how-modern-businesses-use-design-to-reduce-friction',
                'category' => 'Performance Marketing',
                'description' => 'Design is not only about aesthetics. It is one of the clearest ways to remove hesitation and improve the experience from first click to final conversion.',
            ],
        ];

        foreach ($blogPosts as $post) {
            $category = $categories->firstWhere('name', $post['category']) ?: $categories->first();

            Blog::updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'title' => $post['title'],
                    'category_id' => $category?->id,
                    'image' => null,
                    'description' => $post['description'],
                    'status' => 'published',
                ]
            );
        }

        $testimonials = [
            ['name' => 'Sarah Karim', 'title' => 'Marketing Director', 'note' => 'Fourtent gave us a sharper positioning strategy and better creative direction than our previous agency. The quality of our campaigns improved almost immediately.'],
            ['name' => 'Arif Hasan', 'title' => 'Founder, Northstar Studio', 'note' => 'Their editing team understands how to make a brand feel premium without losing clarity. The final content consistently outperformed our expectations.'],
            ['name' => 'Nazia Chowdhury', 'title' => 'Head of Growth', 'note' => 'We finally had dashboards that made sense. The insights were practical, clear, and helped us focus on the channels bringing real revenue.'],
            ['name' => 'Tanvir Rahman', 'title' => 'Brand Lead', 'note' => 'From offer design to content rollout, they helped us build a cleaner story for our audience. The process was strategic and fast.'],
            ['name' => 'Mim Akter', 'title' => 'Operations Manager', 'note' => 'Their team balanced creativity and conversion. The result was polished work with a clear business outcome behind it.'],
            ['name' => 'Rafiul Islam', 'title' => 'CEO, Horizon Labs', 'note' => 'We needed more than aesthetic design; we needed a system that worked. They delivered exactly that, and the engagement quality improved quickly.'],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['name' => $testimonial['name'], 'title' => $testimonial['title']],
                [
                    'image' => null,
                    'note' => $testimonial['note'],
                    'status' => 'active',
                ]
            );
        }

        $brands = [
            ['title' => 'Northstar', 'description' => 'Creative studio for premium brand experiences.'],
            ['title' => 'Apex Motion', 'description' => 'Motion-first studio focused on high-retention video storytelling.'],
            ['title' => 'Velora', 'description' => 'Luxury commerce brand with a conversion-focused digital presence.'],
            ['title' => 'Harbor & Co', 'description' => 'Modern consultancy for positioning, storytelling, and funnel growth.'],
            ['title' => 'Summit Labs', 'description' => 'Product launch partner for ambitious SaaS and service brands.'],
            ['title' => 'Fable House', 'description' => 'Content-led brand system for lifestyle and hospitality businesses.'],
            ['title' => 'Motive Media', 'description' => 'Performance marketing partner for measurable audience growth.'],
            ['title' => 'Luma Studio', 'description' => 'Design-led identity and web brand partner for emerging businesses.'],
            ['title' => 'Oak & Pine', 'description' => 'Brand experience company focused on clarity, trust, and action.'],
            ['title' => 'Nova Peak', 'description' => 'Campaign and media partner for founders who need sharper storytelling.'],
            ['title' => 'Saffron Labs', 'description' => 'Growth and content engine built for social-first digital brands.'],
            ['title' => 'Breeze Commerce', 'description' => 'E-commerce growth partner for conversion-focused brand experiences.'],
        ];

        foreach ($brands as $brand) {
            Brand::updateOrCreate(
                ['slug' => Str::slug($brand['title'])],
                [
                    'title' => $brand['title'],
                    'description' => $brand['description'],
                    'status' => 'active',
                ]
            );
        }

        $typeNames = [
            'Brand Identity',
            'Social Media',
            'Web Design',
            'Video Production',
            'Campaign Marketing',
            'Product Launch',
        ];

        foreach ($typeNames as $typeName) {
            Type::firstOrCreate(['name' => $typeName]);
        }

        $types = Type::all()->keyBy('name');

        $portfolioItems = [
            ['name' => 'Northstar Studio Rebrand', 'type' => 'Brand Identity', 'image' => null, 'description' => 'Full visual identity refresh for a boutique creative studio.', 'keywords' => 'branding, strategy, positioning'],
            ['name' => 'Breeze Commerce Campaign', 'type' => 'Campaign Marketing', 'image' => null, 'description' => 'Performance-driven launch campaign designed to increase awareness and conversions.', 'keywords' => 'ads, funnel, growth'],
            ['name' => 'Saffron Labs Social Sprint', 'type' => 'Social Media', 'image' => null, 'description' => 'Short-form content system created to grow engagement and retention.', 'keywords' => 'social, reels, growth'],
            ['name' => 'Oak & Pine Website', 'type' => 'Web Design', 'image' => null, 'description' => 'High-converting landing experience for an e-commerce lifestyle brand.', 'keywords' => 'website, ux, ecommerce'],
            ['name' => 'Helio Motion Reel', 'type' => 'Video Production', 'image' => null, 'description' => 'Product showcase video built for international audience expansion.', 'keywords' => 'video, motion, explainer'],
            ['name' => 'Velora Launch System', 'type' => 'Product Launch', 'image' => null, 'description' => 'Launch creative and funnel support for an early-stage product rollout.', 'keywords' => 'launch, product, teaser'],
            ['name' => 'Luma Studio Brand Pack', 'type' => 'Brand Identity', 'image' => null, 'description' => 'Messaging, tone, and creative templates for a growing design business.', 'keywords' => 'identity, messaging, design'],
            ['name' => 'Motive Media Growth', 'type' => 'Campaign Marketing', 'image' => null, 'description' => 'Multi-channel acquisition system built to improve lead quality and volume.', 'keywords' => 'media buying, campaigns, leads'],
            ['name' => 'Fable House Content Engine', 'type' => 'Social Media', 'image' => null, 'description' => 'Content roadmap and posting framework for consistent social momentum.', 'keywords' => 'content, calendar, engagement'],
            ['name' => 'Harbor & Co. UX Refresh', 'type' => 'Web Design', 'image' => null, 'description' => 'A cleaner user journey and stronger page hierarchy for higher intent actions.', 'keywords' => 'ux, landing, conversions'],
            ['name' => 'Nova Peak Brand Film', 'type' => 'Video Production', 'image' => null, 'description' => 'Corporate brand film with motion graphics to support investor storytelling.', 'keywords' => 'brand film, corporate, motion'],
            ['name' => 'Summit Launch Kit', 'type' => 'Product Launch', 'image' => null, 'description' => 'Launch assets and landing page bundle for a new SaaS product introduction.', 'keywords' => 'saas, launch, landing page'],
        ];

        foreach ($portfolioItems as $portfolioData) {
            $type = $types->get($portfolioData['type']);

            Portfolio::updateOrCreate(
                ['slug' => Str::slug($portfolioData['name'])],
                [
                    'type_id' => $type?->id,
                    'name' => $portfolioData['name'],
                    'image' => $portfolioData['image'],
                    'keywords' => $portfolioData['keywords'],
                    'description' => $portfolioData['description'],
                    'status' => 'active',
                ]
            );
        }
    }
}
