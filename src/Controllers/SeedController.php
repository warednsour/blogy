<?php

namespace App\Controllers;

use App\Models\Category;
use App\Models\Article;

class SeedController extends BaseController
{
    public function index(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->seed();
        } else {
            $this->render('seed.tpl');
        }
    }

    public function seed(): void
    {
        $categoryModel = new Category();
        $articleModel = new Article();
    
        // 1. Create Categories and store their IDs in a named array
        $categoryData = [
            'web'    => ['name' => 'Web Development', 'description' => 'Frontend and Backend tech.'],
            'devops' => ['name' => 'DevOps & Cloud', 'description' => 'Docker, AWS, and Automation.'],
            'data'   => ['name' => 'Data Science', 'description' => 'Python, AI, and Big Data.'],
            'cyber'  => ['name' => 'Cybersecurity', 'description' => 'Security best practices.'],
        ];
    
        $ids = [];
        foreach ($categoryData as $key => $data) {
            $ids[$key] = $categoryModel->create($data);
        }
    
        // 2. Define Articles grouped by their actual topic
        $articlesByGroup = [
            'web' => [
                ['title' => 'The Rise of Next.js and Server Components', 'description' => 'Why modern React apps are moving logic closer to the server.'],
                ['title' => 'Building Responsive Layouts with CSS Grid', 'description' => 'Design complex layouts without hacks or frameworks.'],
                ['title' => 'The Future of JavaScript After ES2025', 'description' => 'How the language is evolving for performance and safety.'],
                ['title' => 'Tailwind CSS: Love It or Hate It?', 'description' => 'Utility-first CSS examined from a real-world perspective.'],
                ['title' => 'Modern HTML: Features You Probably Ignore', 'description' => 'Semantic tags and attributes that improve accessibility.'],
                ['title' => 'Client vs Server Rendering Explained Clearly', 'description' => 'When SSR wins and when CSR is still the better choice.'],
                ['title' => 'Web Performance Optimization in 2025', 'description' => 'Practical techniques to make your site load instantly.'],
                ['title' => 'Why SPAs Are Losing Popularity', 'description' => 'The hidden costs of heavy client-side applications.'],
                ['title' => 'Progressive Web Apps: Still Relevant?', 'description' => 'What PWAs do well and where they fall short today.'],
                ['title' => 'Modern Form Handling Without JavaScript', 'description' => 'Leverage native browser features for simpler UX.'],
                ['title' => 'Web Animations API vs CSS Animations', 'description' => 'Choosing the right tool for smooth UI motion.'],
                ['title' => 'Designing for Accessibility First', 'description' => 'How inclusive design improves UX for everyone.'],
                ['title' => 'Micro Frontends in Practice', 'description' => 'Scaling large frontend teams without chaos.'],
                ['title' => 'The Hidden Cost of Heavy UI Libraries', 'description' => 'Why minimalism often wins in production apps.'],
                ['title' => 'Web Security Basics Every Frontend Dev Must Know', 'description' => 'Preventing common client-side attack vectors.'],
                ['title' => 'Dark Mode Done Right', 'description' => 'UX and technical considerations for theme switching.'],
                ['title' => 'Optimizing Images for the Modern Web', 'description' => 'Formats, lazy loading, and responsive images explained.'],
                ['title' => 'Why CSS Is More Powerful Than Ever', 'description' => 'Modern features that replace JavaScript solutions.'],
                ['title' => 'Internationalization Pitfalls in Web Apps', 'description' => 'Avoiding common mistakes when going multilingual.'],
                ['title' => 'The Death of jQuery: A Retrospective', 'description' => 'How native APIs replaced the most famous JS library.'],
            ],
        
            'devops' => [
                ['title' => 'Mastering Docker for Local Development', 'description' => 'Create consistent dev environments across teams.'],
                ['title' => 'A Survival Guide to Kubernetes Networking', 'description' => 'Understanding services, ingress, and internal traffic.'],
                ['title' => 'Infrastructure as Code with Terraform', 'description' => 'Provision infrastructure safely and predictably.'],
                ['title' => 'How to Reduce Your Monthly AWS Bill', 'description' => 'Cost optimization strategies that actually work.'],
                ['title' => 'CI/CD Pipelines Explained Simply', 'description' => 'From commit to production without fear.'],
                ['title' => 'Secrets Management the Right Way', 'description' => 'Stop leaking credentials in config files.'],
                ['title' => 'Logging Strategies for Distributed Systems', 'description' => 'How to debug when everything is microservices.'],
                ['title' => 'Monitoring vs Observability', 'description' => 'Why metrics alone are no longer enough.'],
                ['title' => 'Blue-Green vs Canary Deployments', 'description' => 'Choosing the safest deployment strategy.'],
                ['title' => 'Why Your Containers Are Still Slow', 'description' => 'Common performance mistakes in Docker images.'],
                ['title' => 'Disaster Recovery Planning for Small Teams', 'description' => 'Prepare for failure before it happens.'],
                ['title' => 'Self-Hosting vs Cloud Managed Services', 'description' => 'Trade-offs every architect must consider.'],
                ['title' => 'Zero-Downtime Deployments Demystified', 'description' => 'How to deploy without breaking users.'],
                ['title' => 'Scaling Databases Without Panic', 'description' => 'Vertical vs horizontal scaling explained.'],
                ['title' => 'Why Cron Jobs Break in Production', 'description' => 'Safer alternatives for background tasks.'],
                ['title' => 'Environment Parity: Myth or Reality?', 'description' => 'Why prod bugs don’t show up locally.'],
                ['title' => 'Managing Configurations Across Environments', 'description' => 'Avoiding config drift and human error.'],
                ['title' => 'The Real Cost of Downtime', 'description' => 'Why reliability is a business feature.'],
                ['title' => 'Automating Backups the Smart Way', 'description' => 'Backups that are tested, encrypted, and reliable.'],
                ['title' => 'DevOps Anti-Patterns to Avoid', 'description' => 'Practices that look good but hurt long-term.'],
            ],
        
            'data' => [
                ['title' => 'Python for Data Analysis Beyond the Basics', 'description' => 'Advanced Pandas techniques for real datasets.'],
                ['title' => 'Natural Language Processing in the Age of LLMs', 'description' => 'How large models changed text analysis.'],
                ['title' => 'Data Visualization That Actually Communicates', 'description' => 'Turning charts into clear stories.'],
                ['title' => 'SQL Optimization for Large Tables', 'description' => 'Indexes, queries, and performance tuning.'],
                ['title' => 'Why Clean Data Matters More Than Big Data', 'description' => 'Garbage in, garbage out explained.'],
                ['title' => 'ETL Pipelines Explained', 'description' => 'Extract, transform, and load without pain.'],
                ['title' => 'Time Series Analysis for Developers', 'description' => 'Understanding trends, seasonality, and noise.'],
                ['title' => 'Choosing the Right Database for Analytics', 'description' => 'OLAP vs OLTP explained clearly.'],
                ['title' => 'Data Validation Strategies That Scale', 'description' => 'Preventing bad data at the source.'],
                ['title' => 'Machine Learning Without the Hype', 'description' => 'When ML is useful and when it’s not.'],
                ['title' => 'Feature Engineering Basics', 'description' => 'Turning raw data into useful signals.'],
                ['title' => 'Streaming Data with Kafka', 'description' => 'Handling real-time data pipelines.'],
                ['title' => 'Why Dashboards Fail', 'description' => 'Common mistakes in data reporting.'],
                ['title' => 'Explaining AI Results to Non-Technical Users', 'description' => 'Bridging the communication gap.'],
                ['title' => 'Data Privacy for Engineers', 'description' => 'Handling personal data responsibly.'],
                ['title' => 'Batch Processing vs Stream Processing', 'description' => 'Choosing the right processing model.'],
                ['title' => 'Handling Missing Data Correctly', 'description' => 'Imputation techniques that make sense.'],
                ['title' => 'From CSV Chaos to Structured Data', 'description' => 'Cleaning messy datasets efficiently.'],
                ['title' => 'Metrics That Matter in Data Projects', 'description' => 'Avoid vanity numbers and focus on impact.'],
                ['title' => 'Why Most Data Projects Fail', 'description' => 'Lessons learned from real-world cases.'],
            ],
        
            'cyber' => [
                ['title' => 'Securing Your API with OAuth2 and JWT', 'description' => 'Modern authentication strategies explained.'],
                ['title' => 'Top Security Vulnerabilities in Web Apps', 'description' => 'How attackers exploit common mistakes.'],
                ['title' => 'Zero Trust Architecture for Developers', 'description' => 'Designing systems with no implicit trust.'],
                ['title' => 'Why Passwords Are a Bad Idea', 'description' => 'Moving toward passkeys and passwordless auth.'],
                ['title' => 'Understanding CSRF and How to Stop It', 'description' => 'Protecting users from silent attacks.'],
                ['title' => 'SQL Injection Is Still a Problem', 'description' => 'Why it hasn’t disappeared in 2025.'],
                ['title' => 'Securing Microservices Communication', 'description' => 'mTLS, service meshes, and identity.'],
                ['title' => 'Rate Limiting Done Properly', 'description' => 'Stopping abuse without blocking real users.'],
                ['title' => 'The Psychology of Social Engineering', 'description' => 'Why humans are the weakest link.'],
                ['title' => 'Secure File Uploads Explained', 'description' => 'Avoiding malware and server compromise.'],
                ['title' => 'Threat Modeling for Developers', 'description' => 'Thinking like an attacker early.'],
                ['title' => 'Secrets Exposure in Git Repositories', 'description' => 'How leaks happen and how to prevent them.'],
                ['title' => 'Web Application Firewalls Demystified', 'description' => 'What WAFs can and cannot protect.'],
                ['title' => 'Secure Authentication Flows', 'description' => 'Designing login systems that resist attacks.'],
                ['title' => 'Why Encryption Alone Is Not Enough', 'description' => 'Security requires layers, not tools.'],
                ['title' => 'Session Management Best Practices', 'description' => 'Preventing hijacking and fixation attacks.'],
                ['title' => 'Logging Security Events Correctly', 'description' => 'What to log and what to avoid.'],
                ['title' => 'API Abuse Detection Techniques', 'description' => 'Identifying malicious behavior patterns.'],
                ['title' => 'Security Testing in CI Pipelines', 'description' => 'Shift security left without slowing devs.'],
                ['title' => 'Common Security Myths Developers Believe', 'description' => 'Dangerous assumptions that lead to breaches.'],
            ],
        ];
        
    
        $loremContent = "This article explores the core principles behind modern implementation...";
        $images = ['/assets/images/handbag.jpg', '/assets/images/woman-face.jpg', '/assets/images/coffee.jpg'];
        $imgIdx = 0;
        $articleIds = [];
    
        // 3. Loop through groups to ensure correct assignment
        foreach ($articlesByGroup as $groupKey => $articles) {
            $targetCategoryId = $ids[$groupKey]; // Get the ID for 'web', 'devops', etc.
    
            foreach ($articles as $data) {
                $articleId = $articleModel->create([
                    'title'       => $data['title'],
                    'description' => $data['description'],
                    'content'     => $loremContent,
                    'image'       => $images[$imgIdx % count($images)]
                ]);
    
                $articleModel->attachCategories($articleId, [$targetCategoryId]);
                $articleIds[] = $articleId;
                $imgIdx++;
            }
        }
    
        $this->render('seed.tpl', [
            'success' => true,
            'categoriesCreated' => count($ids),
            'articlesCreated' => count($articleIds)
        ]);
    }

}


