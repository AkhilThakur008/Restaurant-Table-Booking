<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us </title>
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

        .header {
            text-align: center;
            margin-bottom: 3rem;
            color: #faebd7;
        }

        .header h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .contact-card {
            background: #2a2a2a;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            transition: transform 0.3s ease;
            border: 1px solid #444;
        }

        .contact-card:hover {
            transform: translateY(-5px);
        }

        .contact-info h2 {
            color: #faebd7;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.8rem;
            background: #1a1a1a;
            border-radius: 8px;
            transition: background 0.3s ease;
            border: 1px solid #333;
        }

        .info-item:hover {
            background: #333;
        }

        .info-item i {
            font-size: 1.2rem;
            margin-right: 1rem;
            color: #faebd7;
            width: 20px;
        }

        .contact-form {
            background: #2a2a2a;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            border: 1px solid #444;
        }

        .contact-form h2 {
            color: #faebd7;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #faebd7;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 1rem;
            border: 2px solid #444;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            background: #1a1a1a;
            color: #faebd7;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #faebd7;
        }

        .btn-submit {
            background: linear-gradient(135deg, #faebd7 0%, #ddd5c7 100%);
            color: #000;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: transform 0.3s ease;
            width: 100%;
            font-weight: 600;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
        }

        .hours-section {
            background: #2a2a2a;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            border: 1px solid #444;
        }

        .hours-section h2 {
            color: #faebd7;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            text-align: center;
        }

        .hours-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .hours-card {
            background: #1a1a1a;
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #333;
        }

        .hours-card h3 {
            color: #faebd7;
            margin-bottom: 1rem;
        }

        .hour-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #333;
            color: #faebd7;
        }

        .hour-item:last-child {
            border-bottom: none;
        }

        .map-section {
            background: #2a2a2a;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            text-align: center;
            border: 1px solid #444;
        }

        .map-section h2 {
            color: #faebd7;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .map-placeholder {
            background: #1a1a1a;
            height: 300px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #faebd7;
            font-size: 1.1rem;
            border: 2px dashed #444;
        }

        .contact-grid{
            display:flex;
            align-item:center;
            justify-content:center;

        }


        @media (max-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .hours-grid {
                grid-template-columns: 1fr;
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
        <div class="header">
            <h1>🍽️ Contact FlavorBook</h1>
            <p>Ready to book your next culinary adventure? We're here to help!</p>
        </div>

        <div class="contact-grid">
            <div class="contact-info contact-card">
                <h2>Get In Touch</h2>
                
                <div class="info-item">
                    <i>📞</i>
                    <div>
                        <strong>Phone:</strong><br>
                        7009022881
                    </div>
                </div>

                <div class="info-item">
                    <i>📧</i>
                    <div>
                        <strong>Email:</strong><br>
                        mymeal@gmail.com
                    </div>
                </div>

                <div class="info-item">
                    <i>📍</i>
                    <div>
                        <strong>Address:</strong><br>
                        Jain Colony Garhdiwala, <br>
                        Punjab | 144207
                    </div>
                </div>

                <div class="info-item">
                    <i>🕒</i>
                    <div>
                        <strong>Response Time:</strong><br>
                        Within 2 hours during business hours
                    </div>
                </div>

                <div class="info-item">
                    <i>💬</i>
                    <div>
                        <strong>Live Chat:</strong><br>
                        Available 24/7 on our website
                    </div>
                </div>
            </div>

            
        </div>

        <div class="hours-section">
            <h2>📅 Booking & Service Hours</h2>
            <div class="hours-grid">
                <div class="hours-card">
                    <h3>Customer Service</h3>
                    <div class="hour-item">
                        <span>Monday - Friday</span>
                        <span>9:00 AM - 8:00 PM</span>
                    </div>
                    <div class="hour-item">
                        <span>Saturday</span>
                        <span>10:00 AM - 6:00 PM</span>
                    </div>
                    <div class="hour-item">
                        <span>Sunday</span>
                        <span>12:00 PM - 5:00 PM</span>
                    </div>
                </div>

                <div class="hours-card">
                    <h3>Online Booking</h3>
                    <div class="hour-item">
                        <span>Available</span>
                        <span>24/7</span>
                    </div>
                    <div class="hour-item">
                        <span>Same-day bookings</span>
                        <span>Until 3:00 PM</span>
                    </div>
                    <div class="hour-item">
                        <span>Advance booking</span>
                        <span>Up to 30 days</span>
                    </div>
                </div>

                <div class="hours-card">
                    <h3>Phone Support</h3>
                    <div class="hour-item">
                        <span>Emergency changes</span>
                        <span>24/7</span>
                    </div>
                    <div class="hour-item">
                        <span>General inquiries</span>
                        <span>9:00 AM - 6:00 PM</span>
                    </div>
                    <div class="hour-item">
                        <span>Catering consultation</span>
                        <span>By appointment</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="map-section">
            <h2>📍 Find Us</h2>
            <div class="map-placeholder">
                
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d6288.414992123133!2d75.75744252465512!3d31.742261054572893!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1755679553251!5m2!1sen!2sin" width="1100" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                
            </div>
            <p style="margin-top: 1rem; color: #faebd7;">
                Located in the heart of the Food District, easily accessible by public transport and with ample parking available.
            </p>
        </div>
    </div>

    <script>
        // Simple form submission handler
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(e.target);
            const name = formData.get('name');
            const email = formData.get('email');
            const inquiryType = formData.get('inquiry-type');
            
            // Simple validation
            if (!name || !email || !inquiryType) {
                alert('Please fill in all required fields.');
                return;
            }
            
            // Simulate form submission
            const submitBtn = document.querySelector('.btn-submit');
            const originalText = submitBtn.textContent;
            
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                alert('Thank you for your message! We\'ll get back to you within 2 hours during business hours.');
                e.target.reset();
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }, 2000);
        });

        // Add smooth hover effects
        document.querySelectorAll('.contact-card, .hours-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>