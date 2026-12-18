<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Subscriber;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $editor = User::updateOrCreate(
            ['email' => 'editor@scoranews.com'],
            [
                'name' => 'Elena Vance',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'title' => 'Editor-in-Chief',
                'bio' => 'Leads editorial strategy and investigative coverage at ScoraNews. Previously reported on technology policy and global markets.',
                'email_verified_at' => now(),
            ]
        );

        $correspondent = User::updateOrCreate(
            ['email' => 'marcus@scoranews.com'],
            [
                'name' => 'Marcus Thorne',
                'password' => Hash::make('password'),
                'role' => 'author',
                'title' => 'Senior Technology & Science Writer',
                'bio' => 'Covers semiconductor supply chains, artificial intelligence, and clean-energy infrastructure.',
                'email_verified_at' => now(),
            ]
        );

        $businessWriter = User::updateOrCreate(
            ['email' => 'claire@scoranews.com'],
            [
                'name' => 'Claire Beaumont',
                'password' => Hash::make('password'),
                'role' => 'author',
                'title' => 'Markets & Culture Columnist',
                'bio' => 'Writes long-form analysis on macroeconomics, creative industries, and modern media.',
                'email_verified_at' => now(),
            ]
        );

        $categoriesData = [
            ['name' => 'World', 'slug' => 'world', 'color' => '#DC2626', 'description' => 'Global affairs, diplomacy, and international dispatches from our correspondents.', 'sort_order' => 1],
            ['name' => 'Technology', 'slug' => 'technology', 'color' => '#4F46E5', 'description' => 'Artificial intelligence, software architecture, cybersecurity, and hardware breakthroughs.', 'sort_order' => 2],
            ['name' => 'Business', 'slug' => 'business', 'color' => '#059669', 'description' => 'Markets, startups, monetary policy, and the companies reshaping global commerce.', 'sort_order' => 3],
            ['name' => 'Science', 'slug' => 'science', 'color' => '#0891B2', 'description' => 'Space exploration, climate engineering, medicine, and peer-reviewed discoveries.', 'sort_order' => 4],
            ['name' => 'Culture', 'slug' => 'culture', 'color' => '#9333EA', 'description' => 'Essays, architecture, cinema, books, and the shifting contours of public life.', 'sort_order' => 5],
            ['name' => 'Sports', 'slug' => 'sports', 'color' => '#EA580C', 'description' => 'Tactical breakdowns, championship coverage, and stories from behind the touchline.', 'sort_order' => 6],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_featured' => true])
            );
        }

        $tagNames = [
            'AI', 'Clean Energy', 'Global Economy', 'Geopolitics', 'Semiconductors',
            'Spaceflight', 'Urban Design', 'Cybersecurity', 'Championships', 'Media',
        ];

        $tags = [];
        foreach ($tagNames as $tagName) {
            $tag = Tag::firstOrCreate(
                ['slug' => str($tagName)->slug()->toString()],
                ['name' => $tagName]
            );
            $tags[$tag->slug] = $tag;
        }

        $articles = [
            [
                'title' => 'Inside the Global Race to Rewire Power Grids for an AI-Heavy Decade',
                'slug' => 'global-race-rewire-power-grids-ai-decade',
                'category' => 'technology',
                'author' => $correspondent,
                'is_featured' => true,
                'is_breaking' => true,
                'views_count' => 14820,
                'hours_ago' => 2,
                'featured_image' => 'images/articles/technology.svg',
                'image_caption' => 'Next-generation grid interconnects are becoming the decisive bottleneck for sovereign compute clusters.',
                'excerpt' => 'Hyperscale data centers and industrial electrification are forcing utilities to modernize transmission lines at a pace unseen since the 1960s.',
                'tags' => ['ai', 'clean-energy', 'semiconductors'],
                'content' => <<<'MD'
Across three continents, energy ministers and cloud architects are confronting the same stubborn constraint: silicon is shipping faster than copper can carry current.

For more than two decades, electricity demand in major post-industrial economies remained remarkably flat. Efficiency gains in lighting, appliances, and commercial HVAC offset steady population growth. That era has decisively ended.

## The New Baseload Reality

Utility planners now model gigawatt-scale cluster requests from regional AI hubs alongside electric vehicle fleets and heat-pump adoption. In several European and North American interconnect queues, wait times for high-voltage substations have stretched past five years.

> "You can fabricate a rack of accelerators in months, but permitting and stringing a 400-kilovolt corridor across jurisdictions still operates on a generational clock," noted one grid reliability director interviewed by ScoraNews.

Engineers are responding with a three-part playbook:

- **Grid-enhancing technologies (GETs):** Dynamic line rating sensors and solid-state power flow controllers that unlock 15–30% latent capacity on existing towers.
- **Co-located storage & nuclear restarts:** Pairing industrial loads directly with firm, zero-carbon generation to bypass congested regional bottlenecks.
- **Software-defined load shifting:** Training workloads that throttle down during peak evening residential ramps and absorb surplus midday solar.

## What Comes Next

Capital expenditures among transmission operators are projected to hit record highs through 2028. For policymakers, the strategic question is no longer whether clean electrons are cheap enough—it is whether permitting reform can keep pace with computational ambition.
MD,
            ],
            [
                'title' => 'Port Cities Forge New Maritime Corridors as Trade Routes Diversify',
                'slug' => 'port-cities-forge-new-maritime-corridors-trade-routes',
                'category' => 'world',
                'author' => $editor,
                'is_featured' => true,
                'is_breaking' => true,
                'views_count' => 11340,
                'hours_ago' => 5,
                'featured_image' => 'images/articles/world.svg',
                'image_caption' => 'Automated container terminals across the Mediterranean and Indian Ocean are expanding capacity ahead of 2027.',
                'excerpt' => 'Shipping alliances and regional governments are investing billions in resilient deep-water hubs to shorten supply chains and hedge chokepoint risks.',
                'tags' => ['geopolitics', 'global-economy'],
                'content' => <<<'MD'
From Tangier to Colombo, crane skylines are rising over reclaimed harbor basins as maritime planners redraw the map of global freight.

After years of disruption along traditional canal chokepoints, logistics firms have shifted from chasing single-route efficiency to building redundant, multi-corridor networks.

## Friend-Shoring Meets Deep-Water Infrastructure

Regional manufacturers in Southeast Asia, North Africa, and Latin America are demanding direct feeder links that bypass legacy transshipment bottlenecks. New green-fuel bunkering stations—capable of supplying green methanol and shore power—have become standard clauses in 30-year port concessions.

1. Automated customs clearance platforms have cut average berth dwell times by nearly 22% in participating hubs.
2. Rail-to-port intermodal spurs are pulling long-haul freight off congested coastal highways.
3. Shared digital bills of lading are reducing paper delays across border agencies.

Trade analysts caution that new corridors take years to mature, yet the capital commitment already underway suggests a permanently more multipolar shipping architecture.
MD,
            ],
            [
                'title' => 'Central Banks Weigh Productivity Surprises Against Sticky Services Inflation',
                'slug' => 'central-banks-weigh-productivity-surprises-services-inflation',
                'category' => 'business',
                'author' => $businessWriter,
                'is_featured' => true,
                'is_breaking' => false,
                'views_count' => 9650,
                'hours_ago' => 9,
                'featured_image' => 'images/articles/business.svg',
                'image_caption' => 'Bond traders are closely watching quarterly output-per-hour revisions across G7 economies.',
                'excerpt' => 'Unexpected gains in software-assisted workflows are complicating traditional interest-rate models ahead of the winter policy meetings.',
                'tags' => ['global-economy', 'ai'],
                'content' => <<<'MD'
Monetary policymakers heading into their final quarterly reviews of the year face a welcome but perplexing puzzle: labor productivity is ticking upward even as headline hiring cools.

For corporate treasurers and equity strategists, that combination alters the calculus for borrowing costs in 2027.

## Why Services Prices Remain Stubborn

While goods disinflation has largely run its course, insurance, healthcare administration, and hospitality wages continue to exert upward pressure on core indices. Rate-setters are reluctant to declare premature victory while wage settlements hover above pre-2020 norms.

Yet early evidence from mid-sized logistics, accounting, and software firms points to measurable output gains per worker—giving central bankers slightly more room to wait for cleaner data before tightening further.
MD,
            ],
            [
                'title' => 'Orbital Telescopes Capture High-Resolution Chemical Maps of Rocky Exoplanets',
                'slug' => 'orbital-telescopes-capture-chemical-maps-rocky-exoplanets',
                'category' => 'science',
                'author' => $correspondent,
                'is_featured' => true,
                'is_breaking' => false,
                'views_count' => 8410,
                'hours_ago' => 14,
                'featured_image' => 'images/articles/science.svg',
                'image_caption' => 'Spectrographic signatures reveal layered cloud chemistry around nearby M-dwarf systems.',
                'excerpt' => 'A multi-institution survey published this week narrows down which nearby terrestrial worlds retain dense, heat-trapping atmospheres.',
                'tags' => ['spaceflight'],
                'content' => <<<'MD'
Astronomers analyzing hundreds of hours of infrared transit spectra have assembled the clearest atmospheric inventory yet of Earth-sized planets orbiting neighboring red dwarf stars.

Because red dwarfs emit frequent ultraviolet flares, researchers long debated whether close-in rocky worlds could hold onto volatile gases over billions of years. The new dataset shows a split picture: planets with high surface gravity and sulfur-rich hazes appear far more resilient than previously modeled.

## Precision Spectroscopy at Scale

By stacking repeated eclipse measurements, teams isolated subtle absorption troughs caused by carbon dioxide and water vapor—laying the calibration groundwork for next-generation direct-imaging coronagraphs scheduled for launch early next decade.
MD,
            ],
            [
                'title' => 'Why Independent Print & Digital Magazines Are Quietly Staging a Comeback',
                'slug' => 'independent-print-digital-magazines-comeback',
                'category' => 'culture',
                'author' => $businessWriter,
                'is_featured' => false,
                'is_breaking' => false,
                'views_count' => 6290,
                'hours_ago' => 20,
                'featured_image' => 'images/articles/culture.svg',
                'image_caption' => 'Reader-supported editorial collectives are thriving on curated depth over algorithmic volume.',
                'excerpt' => 'Exhausted by infinite feeds, readers are returning to finite, thoughtfully edited publications with clear voices and community events.',
                'tags' => ['media', 'urban-design'],
                'content' => <<<'MD'
In a media landscape saturated with synthetic summaries and fleeting clips, small newsrooms and quarterly print journals are reporting something unexpected: rising renewal rates.

The secret is not nostalgia—it is editorial restraint. Instead of chasing every trending keyword, independent titles are bundling crisp morning briefings with deep weekend essays and local salon gatherings.

## Trust as a Design Principle

Clean typography, transparent sourcing, and direct reader correspondence create an anchor of reliability. For readers navigating noisy feeds, knowing *who* edited a story—and *why* it matters—remains irreplaceable.
MD,
            ],
            [
                'title' => 'Tactical Evolution: How High-Pressing Clubs Are Adapting to Packed Calendars',
                'slug' => 'tactical-evolution-high-pressing-clubs-packed-calendars',
                'category' => 'sports',
                'author' => $editor,
                'is_featured' => false,
                'is_breaking' => true,
                'views_count' => 10450,
                'hours_ago' => 4,
                'featured_image' => 'images/articles/sports.svg',
                'image_caption' => 'Sports science departments now dictate pressing triggers as much as touchline coaches.',
                'excerpt' => 'With expanded continental tournaments compressing recovery windows, elite managers are trading relentless sprints for selective traps.',
                'tags' => ['championships'],
                'content' => <<<'MD'
Five years ago, winning the ball back within six seconds was treated as universal dogma across Europe's top divisions. This season, look closer at the GPS telemetry: the smartest sides are choosing *when* not to run.

Facing 60-match campaigns, coaching staffs are deploying "hybrid mid-blocks"—conserving explosive sprints for specific touchline triggers while resting in compact 4-4-2 shapes during low-threat possession phases.

## The Rise of the 23-Player Rotation

Substitutions before the 60th minute have jumped sharply across league play, turning tactical flexibility and bench chemistry into decisive title-race differentiators.
MD,
            ],
            [
                'title' => 'Zero-Trust Identity Standards Move From Enterprise IT to Consumer Hardware',
                'slug' => 'zero-trust-identity-standards-consumer-hardware',
                'category' => 'technology',
                'author' => $correspondent,
                'is_featured' => false,
                'is_breaking' => false,
                'views_count' => 5320,
                'hours_ago' => 28,
                'featured_image' => 'images/articles/technology.svg',
                'image_caption' => 'Hardware-backed passkeys are phasing out SMS codes across banking and news platforms.',
                'excerpt' => 'Chipmakers and browser vendors have aligned on seamless cryptographic attestation that cuts phishing losses dramatically.',
                'tags' => ['cybersecurity', 'semiconductors'],
                'content' => <<<'MD'
Password managers helped users survive the last decade of web security, but phishing-resistant passkeys bound directly to device secure enclaves are rapidly becoming the default.

Major financial institutions report that accounts protected by hardware-bound credentials experience near-zero credential-stuffing compromises—prompting regulators to accelerate phase-outs of legacy SMS one-time codes.
MD,
            ],
            [
                'title' => 'European Rail Operators Unveil Unified Night-Train Booking Backbone',
                'slug' => 'european-rail-operators-unified-night-train-booking',
                'category' => 'world',
                'author' => $businessWriter,
                'is_featured' => false,
                'is_breaking' => false,
                'views_count' => 4910,
                'hours_ago' => 36,
                'featured_image' => 'images/articles/world.svg',
                'image_caption' => 'Cross-border sleeper services will share real-time inventory and missed-connection protections.',
                'excerpt' => 'After years of fragmented ticketing portals, a shared open standard promises seamless multi-country rail itineraries.',
                'tags' => ['urban-design', 'clean-energy'],
                'content' => <<<'MD'
Booking a cross-border sleeper train across three European operators used to require patience, multiple browser tabs, and luck. Starting next spring, a harmonized open ticketing protocol will let travelers book unified through-fares with guaranteed re-accommodation if a leg runs late.

Transport advocates say the technical breakthrough removes one of the biggest friction points holding back medium-distance rail over short-haul flights.
MD,
            ],
            [
                'title' => 'How Mid-Size Cities Are Turning Dead Malls Into Mixed-Use Housing & Labs',
                'slug' => 'mid-size-cities-turning-dead-malls-mixed-use-housing',
                'category' => 'business',
                'author' => $businessWriter,
                'is_featured' => false,
                'is_breaking' => false,
                'views_count' => 4180,
                'hours_ago' => 48,
                'featured_image' => 'images/articles/business.svg',
                'image_caption' => 'Adaptive reuse zoning unlocks transit-linked apartments and light-industrial workshops.',
                'excerpt' => 'Municipal planners are rewriting parking minimums to transform sprawling asphalt lots into walkable neighborhood centers.',
                'tags' => ['urban-design', 'global-economy'],
                'content' => <<<'MD'
Across regional corridors, aging retail anchors sitting atop prime highway and transit junctions are getting a second life. Rather than demolishing everything at once, developers are carving open-air courtyards through former department stores—layering timber apartments above clinics, libraries, and prototyping studios.

City councils report that revitalized parcels generate more than triple the municipal tax yield per acre compared with legacy surface parking lots.
MD,
            ],
            [
                'title' => 'Deep-Ocean Sensors Reveal Faster Heat Exchange Along Subpolar Currents',
                'slug' => 'deep-ocean-sensors-reveal-heat-exchange-subpolar-currents',
                'category' => 'science',
                'author' => $correspondent,
                'is_featured' => false,
                'is_breaking' => false,
                'views_count' => 3890,
                'hours_ago' => 60,
                'featured_image' => 'images/articles/science.svg',
                'image_caption' => 'Autonomous profiling floats are transmitting real-time salinity and temperature profiles from 2,000 meters down.',
                'excerpt' => 'Updated ocean-circulation datasets give climate forecasters sharper seasonal rainfall and winter storm predictions.',
                'tags' => ['clean-energy'],
                'content' => <<<'MD'
An international fleet of battery-efficient autonomous floats has completed its first winter sweep beneath sea ice margins, delivering continuous measurements of deep-water overturning.

By feeding live subsurface readings into coupled atmospheric models, meteorological agencies expect meaningful improvements in 60-to-90-day precipitation outlooks for agriculture and reservoir managers.
MD,
            ],
        ];

        foreach ($articles as $item) {
            $article = Article::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'user_id' => $item['author']->id,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],
                    'featured_image' => $item['featured_image'],
                    'image_caption' => $item['image_caption'],
                    'status' => 'published',
                    'is_featured' => $item['is_featured'],
                    'is_breaking' => $item['is_breaking'],
                    'views_count' => $item['views_count'],
                    'published_at' => now()->subHours($item['hours_ago']),
                ]
            );

            $tagIds = collect($item['tags'])
                ->map(fn ($slug) => $tags[$slug]->id ?? null)
                ->filter()
                ->all();
            $article->tags()->sync($tagIds);
        }

        $leadArticle = Article::where('slug', 'global-race-rewire-power-grids-ai-decade')->first();
        if ($leadArticle && $leadArticle->comments()->count() === 0) {
            Comment::create([
                'article_id' => $leadArticle->id,
                'author_name' => 'David Okafor',
                'author_email' => 'david@example.com',
                'body' => 'Great breakdown on interconnect queues—grid-enhancing technologies rarely get enough coverage compared with chip announcements.',
                'is_approved' => true,
            ]);
            Comment::create([
                'article_id' => $leadArticle->id,
                'author_name' => 'Hannah Lindqvist',
                'author_email' => 'hannah@example.com',
                'body' => 'The point about software-defined load shifting around evening solar ramps is spot on. Utilities need dynamic tariffs to match.',
                'is_approved' => true,
            ]);
        }

        Subscriber::firstOrCreate(
            ['email' => 'reader@scoranews.com'],
            ['is_active' => true, 'subscribed_at' => now()->subDays(3)]
        );
    }
}
