<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us </title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #faebd7;
            /* background: linear-gradient(135deg, #1a1a1a 0%, #000000 100%); */
            background-color:#a5855bff;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .hero-section {
            text-align: center;
            margin-bottom: 4rem;
            padding: 3rem 0;
        }

        .hero-section h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            color: #faebd7;
        }

        .hero-section .subtitle {
            font-size: 1.4rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .hero-section .tagline {
            font-size: 1.1rem;
            font-style: italic;
            color: #ddd5c7;
        }

        .section-card {
            background: #2a2a2a;
            border-radius: 15px;
            padding: 3rem;
            margin-bottom: 3rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            border: 1px solid #444;
            transition: transform 0.3s ease;
        }

        .section-card:hover {
            transform: translateY(-5px);
        }

        .section-card h2 {
            color: #faebd7;
            font-size: 2.2rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .section-card p {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 1.5rem;
            text-align: justify;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }

        .stat-item {
            background: #1a1a1a;
            padding: 2rem;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #333;
            transition: transform 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            background: #333;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: #faebd7;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.1rem;
            color: #ddd5c7;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .team-member {
            background: #1a1a1a;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            border: 1px solid #333;
            transition: transform 0.3s ease;
        }

        .team-member:hover {
            transform: translateY(-5px);
            background: #333;
        }

        .team-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #faebd7 0%, #ddd5c7 100%);
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #000;
        }

        .team-name {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #faebd7;
        }

        .team-role {
            font-size: 1rem;
            color: #ddd5c7;
            margin-bottom: 1rem;
        }

        .team-bio {
            font-size: 0.95rem;
            line-height: 1.5;
            color: #faebd7;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .value-item {
            background: #1a1a1a;
            padding: 2.5rem;
            border-radius: 12px;
            border: 1px solid #333;
            transition: transform 0.3s ease;
        }

        .value-item:hover {
            transform: translateY(-5px);
            background: #333;
        }

        .value-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
        }

        .value-title {
            font-size: 1.4rem;
            font-weight: bold;
            margin-bottom: 1rem;
            color: #faebd7;
        }

        .value-description {
            font-size: 1rem;
            line-height: 1.6;
            color: #faebd7;
        }

        .timeline {
            position: relative;
            margin: 3rem 0;
        }

        .timeline-item {
            background: #1a1a1a;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border: 1px solid #333;
            position: relative;
            transition: transform 0.3s ease;
        }

        .timeline-item:hover {
            transform: translateX(10px);
            background: #333;
        }

        .timeline-year {
            font-size: 1.5rem;
            font-weight: bold;
            color: #faebd7;
            margin-bottom: 1rem;
        }

        .timeline-content {
            font-size: 1rem;
            line-height: 1.6;
        }

        .cta-section {
            background: linear-gradient(135deg, #faebd7 0%, #ddd5c7 100%);
            color: #000;
            padding: 4rem;
            border-radius: 15px;
            text-align: center;
            margin-top: 4rem;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .cta-section p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .cta-button {
            background: #000;
            color: #faebd7;
            padding: 1rem 2.5rem;
            border: none;
            border-radius: 8px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: transform 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button:hover {
            transform: translateY(-3px);
        }

        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.5rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .team-grid,
            .values-grid {
                grid-template-columns: 1fr;
            }
            
            .section-card {
                padding: 2rem;
            }
        }
        header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background-color: black;
    color: white;
    padding: 10px 20px;
   
}

#logo {
    width: 60px;
    border-radius: 50%;
}

/* Navigation */
nav {
    display: flex;
    align-items: center;
}

#nav-links {
    display: flex;
    list-style: none;
}

#nav-links li {
    margin: 0 10px;
    padding: 10px 15px;
    cursor: pointer;
    border-radius: 20px;
    transition:  0.4s;
}

#nav-links li:hover {
    background-color: white;
    color: black;
}

#menu-toggle {
    display: none;
    font-size: 28px;
    background: none;
    border: none;
    color: white;
    cursor: pointer;
}
  nav ul li a{
        text-decoration:none;
        color:white;
    }
     nav ul li a:hover{
        text-decoration:none;
        color:black;
    }
    </style>
</head>
<body>
     <header>
        <a href="open.php"><img id="logo" src="img/images.png" alt="MyMeal Logo" href="open.php"></a>
        
        <nav>
            <ul id="nav-links">
                <li><a href="open.php">Home</a></li>
                <li><a href="contact2.php">Contact</a></li>
                <li><a href="about.php">About us</a></li>
            </ul>
            <button id="menu-toggle">☰</button>
        </nav>
    </header>
    <div class="container">
        <div class="hero-section">
            <h1>🍽️ About FlavorBook</h1>
            <p class="subtitle">Connecting food lovers with extraordinary culinary experiences</p>
            <p class="tagline">"Where every meal tells a story"</p>
        </div>

        <div class="section-card">
            <h2>Our Story</h2>
            <p>Founded in 2018, FlavorBook began as a simple idea: to bridge the gap between passionate food enthusiasts and exceptional dining experiences. What started as a small platform connecting local restaurants with adventurous diners has evolved into a comprehensive culinary ecosystem that celebrates the art of food.</p>
            <p>Our journey started when our founders, both avid food lovers, found themselves frustrated with the limited options for discovering unique dining experiences beyond mainstream restaurants. They envisioned a platform where hidden gems, pop-up events, private chefs, and specialty cuisines could find their audience of discerning food enthusiasts.</p>
            <p>Today, FlavorBook has grown into a trusted platform that serves thousands of food lovers and hundreds of culinary professionals, creating memorable experiences that go far beyond a simple meal.</p>
        </div>

        <div class="section-card">
            <h2>Our Mission</h2>
            <p>At FlavorBook, we believe that food is more than sustenance—it's culture, art, memory, and connection all rolled into one extraordinary experience. Our mission is to democratize access to exceptional culinary experiences while supporting talented chefs, restaurateurs, and food artisans in sharing their passion with the world.</p>
            <p>We're committed to building a community where culinary creativity thrives, where diners can discover their next favorite dish, and where every meal becomes an opportunity for connection and discovery.</p>
        </div>

        <div class="section-card">
            <h2>By The Numbers</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">50K+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">1,200+</div>
                    <div class="stat-label">Partner Restaurants</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">500K+</div>
                    <div class="stat-label">Meals Booked</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">4.9</div>
                    <div class="stat-label">Average Rating</div>
                </div>
            </div>
        </div>

        <div class="section-card">
            <h2>Meet Our Team</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="team-photo">👨‍🍳</div>
                    <div class="team-name">Marcus Chen</div>
                    <div class="team-role">Founder & CEO</div>
                    <div class="team-bio">Former chef turned entrepreneur, Marcus brings 15 years of culinary experience and a passion for connecting food lovers with extraordinary experiences.</div>
                </div>
                <div class="team-member">
                    <div class="team-photo">👩‍💼</div>
                    <div class="team-name">Sarah Rodriguez</div>
                    <div class="team-role">Co-Founder & CTO</div>
                    <div class="team-bio">Tech innovator with a love for food culture, Sarah leads our technology initiatives and ensures our platform delivers seamless experiences.</div>
                </div>
                <div class="team-member">
                    <div class="team-photo">👨‍🎨</div>
                    <div class="team-name">James Wellington</div>
                    <div class="team-role">Head of Partnerships</div>
                    <div class="team-bio">With a background in hospitality management, James cultivates relationships with restaurants and chefs to expand our culinary offerings.</div>
                </div>
            </div>
        </div>

        <div class="section-card">
            <h2>Our Values</h2>
            <div class="values-grid">
                <div class="value-item">
                    <div class="value-icon">🌟</div>
                    <div class="value-title">Quality First</div>
                    <div class="value-description">We carefully curate every restaurant and experience on our platform to ensure exceptional quality and authenticity.</div>
                </div>
                <div class="value-item">
                    <div class="value-icon">🤝</div>
                    <div class="value-title">Community</div>
                    <div class="value-description">Building meaningful connections between food lovers, chefs, and restaurants is at the heart of everything we do.</div>
                </div>
                <div class="value-item">
                    <div class="value-icon">🌱</div>
                    <div class="value-title">Sustainability</div>
                    <div class="value-description">We promote sustainable dining practices and support restaurants committed to environmental responsibility.</div>
                </div>
                <div class="value-item">
                    <div class="value-icon">🎯</div>
                    <div class="value-title">Innovation</div>
                    <div class="value-description">Continuously improving our platform and services to deliver the best possible experience for our users.</div>
                </div>
            </div>
        </div>

        <div class="section-card">
            <h2>Our Journey</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-year">2018</div>
                    <div class="timeline-content">FlavorBook was founded with 5 partner restaurants and a dream to revolutionize food booking.</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2019</div>
                    <div class="timeline-content">Reached 1,000 bookings and expanded to include specialty dining experiences and pop-up events.</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2020</div>
                    <div class="timeline-content">Pivoted during the pandemic to support restaurants with delivery and takeout booking services.</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2021</div>
                    <div class="timeline-content">Launched our mobile app and introduced virtual cooking classes and wine tastings.</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2022</div>
                    <div class="timeline-content">Expanded to 10 major cities and partnered with renowned culinary schools.</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2023</div>
                    <div class="timeline-content">Introduced AI-powered meal recommendations and sustainable dining badges.</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2024</div>
                    <div class="timeline-content">Reached 1,000+ partner restaurants and launched our catering marketplace.</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2025</div>
                    <div class="timeline-content">Continuing to innovate with new features and expanding our global footprint.</div>
                </div>
            </div>
        </div>

        <div class="cta-section">
            <h2>Ready to Discover Your Next Favorite Meal?</h2>
            <p>Join thousands of food enthusiasts who trust FlavorBook for their culinary adventures.</p>
            <a href="open.php" class="cta-button">Start Booking Today</a>
        </div>
    </div>

    <script>
        // Add smooth scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Initially hide elements for animation
        document.querySelectorAll('.section-card, .stat-item, .team-member, .value-item, .timeline-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Add counter animation for stats
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target;
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current);
                }
            }, 50);
        }

        // Animate counters when they come into view
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const numberEl = entry.target.querySelector('.stat-number');
                    const target = parseInt(numberEl.textContent.replace(/[^0-9.]/g, ''));
                    
                    if (numberEl.textContent.includes('K')) {
                        animateCounter(numberEl, target);
                        setTimeout(() => {
                            numberEl.textContent = target + 'K+';
                        }, 2500);
                    } else if (numberEl.textContent.includes('.')) {
                        numberEl.textContent = '4.9';
                    } else {
                        animateCounter(numberEl, target);
                        setTimeout(() => {
                            numberEl.textContent = target + '+';
                        }, 2500);
                    }
                    
                    statsObserver.unobserve(entry.target);
                }
            });
        });

        document.querySelectorAll('.stat-item').forEach(item => {
            statsObserver.observe(item);
        });
    </script>
</body>
</html>