<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyMeal</title>
    <style>
/* Basic Reset */
* {
    padding: 0;
    margin: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
}

/* Header */
header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background-color: black;
    color: white;
    padding: 10px 20px;
     position:fixed;
    width: 100%;
    z-index: 1;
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

/* Hero Section */
#main {
    background: url('img/bg2.jpg') no-repeat center/cover;
    height: 500px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    opacity: 0.95;
    padding: 20px;
}

#maintitle {
    font-size: 40px;
}

#mainp p {
    font-size: 18px;
    margin: 10px 0;
    max-width: 600px;
}

#orbtn {
    margin-top: 20px;
    width: 160px;
    height: 45px;
    border-radius: 50px;
    border: none;
    background-color: rgb(126, 39, 7);
    color: white;
    font-size: 18px;
    cursor: pointer;
}

/* Services */
.sec {
    background-color: antiquewhite;
    padding: 50px 20px;
    text-align: center;
}

.services-container {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 20px;
    margin-top: 40px;
}

.box {
    flex: 1 1 250px;
    max-width: 320px;
    border: 1px solid black;
    border-radius: 20px;
    background: white;
    padding: 20px;
}

.boxitem {
    width: 100%;
    max-width: 200px;
}

h5 {
    margin: 15px 0;
    font-size: 20px;
}

.boxip {
    font-size: 16px;
    color: #333;
}

/* Booking Section */
.booking-section {
    background-color: #f8f9fa;
    padding: 60px 20px;
    text-align: center;
}

.booking-container {
    max-width: 800px;
    margin: 0 auto;
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    border: 2px solid #ddd;
}

.booking-form {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.form-group {
    display: flex;
    flex-direction: column;
    text-align: left;
}

.form-group label {
    margin-bottom: 8px;
    font-weight: bold;
    color: #333;
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 16px;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: rgb(126, 39, 7);
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.booking-btn {
    grid-column: 1 / -1;
    background-color: rgb(126, 39, 7);
    color: white;
    border: none;
    padding: 15px 30px;
    border-radius: 50px;
    font-size: 18px;
    cursor: pointer;
    margin-top: 20px;
}

.booking-btn:hover {
    background-color: rgb(100, 30, 5);
}

/* Menu Preview Section */
.menu-preview {
    background-color: antiquewhite;
    padding: 60px 20px;
    text-align: center;
}

.menu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    margin-top: 40px;
    max-width: 1200px;
    margin-left: auto;
    margin-right: auto;
}

.menu-item {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    border: 1px solid black;
}

.menu-item img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 15px;
}

.menu-item h4 {
    color: #333;
    margin-bottom: 10px;
    font-size: 20px;
}

.menu-item p {
    color: #666;
    margin-bottom: 15px;
    line-height: 1.5;
}

.menu-price {
    font-size: 24px;
    font-weight: bold;
    color: rgb(126, 39, 7);
    margin-bottom: 15px;
}

.add-to-booking {
    background: rgb(126, 39, 7);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 25px;
    cursor: pointer;
}

.add-to-booking:hover {
    background-color: rgb(100, 30, 5);
}

/* Clients Section */
.clients {
    background-color: antiquewhite;
    padding: 50px 20px;
    text-align: center;
}

.clients-container {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
    margin-top: 20px;
}

.clients-container img {
    width: 120px;
    max-width: 100%;
    transition: transform 0.3s;
}

.clients-container img:hover {
    transform: scale(1.1);
}

/* Contact Section */
.contact {
    padding: 50px 20px;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    gap: 40px;
    flex-wrap: wrap;
}

.contact-form {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: 350px;
}

.contact-form label {
    margin-top: 10px;
    font-weight: bold;
}

.contact-form input,
.contact-form textarea {
    margin-top: 5px;
    padding: 10px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 100%;
}

.contact-form textarea {
    height: 120px;
    resize: none;
}

.contact-form button {
    margin-top: 20px;
    background-color: rgb(126, 39, 7);
    color: white;
    padding: 12px;
    border: none;
    border-radius: 5px;
    font-size: 18px;
    cursor: pointer;
    transition:  0.3s;
}

.contact-form button:hover {
    background-color: rgb(100, 30, 5);
}

footer{
    background-color: black;
    color: white;
    text-align: center;
    padding: 20px;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background-color: white;
    margin: 10% auto;
    padding: 30px;
    border-radius: 15px;
    width: 90%;
    max-width: 500px;
    text-align: center;
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: black;
}

/*  Responsive Design */
@media (max-width: 1024px) {
    .clients-container img {
        width: 100px;
    }
    .contact {
        gap: 30px;
    }
}

@media (max-width: 768px) {
    .clients-container img {
        width: 80px;
    }
    .contact {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .contact-image img {
        max-width: 200px;
        margin-top: 20px;
    }
    
    #nav-links {
        display: none;
        flex-direction: column;
        background: black;
        position: absolute;
        top: 80px;
        right: 20px;
        width: 200px;
        text-align: right;
        padding: 10px;
    }

    #nav-links.show {
        display: flex;
    }

    #menu-toggle {
        display: block;
        
    }

    #maintitle {
        font-size: 28px;
    }

    #mainp p {
        font-size: 16px;
    }

    .services-container {
        flex-direction: column;
        align-items: center;
    }
    
    .booking-form {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .clients-container {
        gap: 20px;
    }
    .clients-container img {
        width: 60px;
    }
    .contact-form {
        max-width: 100%;
    }
    
    .booking-container {
        padding: 20px;
    }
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
        <img id="logo" src="img/images.png" alt="MyMeal Logo" onclick="scrollToSection('main')" >
        <nav>
            <ul id="nav-links">
                <li onclick="scrollToSection('main')">Home</li>
                <li onclick="scrollToSection('services')">Services</li>
                <li onclick="scrollToSection('booking')">Book Table</li>
                <li><a href="contact2.php">Contact</a></li>
                <li><a href="about.php">About us</a></li>
            </ul>
            <button id="menu-toggle">☰</button>
        </nav>
    </header>

    <main id="main">
        <div id="title"><h1 id="maintitle">Welcome to MyMeal</h1></div>
        <div id="mainp">
            <p>Order your favorite meals anytime, anywhere. Fresh, fast, and delivered to your doorstep.</p>
        </div>
        <div id="order"><button id="orbtn" onclick="scrollToSection('booking')">Book Table</button></div>
    </main>

    <section id="services" class="sec">
        <h3>Our Services</h3>
        <div class="services-container">
            <div class="box">
                <img class="boxitem" src="img/chi.webp" alt="Chicken Dish">
                <h5>Food Ordering</h5>
                <p class="boxip">Browse our menu and order your favorite meals with just a few clicks.</p>
            </div>
            <div class="box">
                <img class="boxitem" src="img/motorbike-png.png" alt="Delivery Bike">
                <h5>Fast Delivery</h5>
                <p class="boxip">We deliver hot and fresh meals quickly to your home or office.</p>
            </div>
            <div class="box">
                <img class="boxitem" src="img/pizza.png" alt="Pizza">
                <h5>Variety of Meals</h5>
                <p class="boxip">From pizzas to healthy salads, enjoy a wide selection of delicious options.</p>
            </div>
        </div>
    </section>

    <!-- Menu Preview Section -->
    <section class="menu-preview">
        <h3>Our Popular Dishes</h3>
        <div class="menu-grid">
            <div class="menu-item">
                <img src="img/pizza.png" alt="Margherita Pizza" >
                <h4>Margherita Pizza</h4>
                <p>Fresh tomatoes, mozzarella cheese, and basil on a crispy crust</p>
                <div class="menu-price">₹299</div>
                <button class="add-to-booking" onclick="addToBooking('Margherita Pizza', 299)">Add to Booking</button>
            </div>
            <div class="menu-item">
                <img src="img/baked-chicken-tabaka-with-spices.jpg" alt="Grilled Chicken">
                <h4>Grilled Chicken</h4>
                <p>Tender grilled chicken breast with herbs and spices</p>
                <div class="menu-price">₹399</div>
                <button class="add-to-booking" onclick="addToBooking('Grilled Chicken', 399)">Add to Booking</button>
            </div>
            <div class="menu-item">
                <img src="img/aaa.png" alt="Chicken Pizza" width="100px" >
                <h4>Chicken Supreme Pizza</h4>
                <p>Loaded with chicken, peppers, onions and cheese</p>
                <div class="menu-price">₹449</div>
                <button class="add-to-booking" onclick="addToBooking('Chicken Supreme Pizza', 449)">Add to Booking</button>
            </div>
        </div>
    </section>
     <!-- Our Clients Section -->
    <section class="clients">
        <h3>Our Clients</h3>
        <div class="clients-container">
            <img src="img/zomato2.png" alt="Zomato">
            <img src="img/coca.jpg" alt="Coca Cola">
            <img src="img/nestle.png" alt="Nestlé">
            <img src="img/mcdonalds.png" alt="McDonald's">
        </div>
    </section>

    <!-- Booking Section -->
    <section id="booking" class="booking-section">
        <div class="booking-container">
            <h2>Book Your Table</h2>
            <p>Reserve your table and pre-order your favorite meals</p>
            
            <form class="booking-form" id="bookingForm" action="process_booking.php" method="POST">
                <div class="form-group">
                    <label for="customerName">Full Name</label>
                    <input type="text" id="customerName" name="customer_name" required>
                </div>
                
                <div class="form-group">
                    <label for="customerEmail">Email</label>
                    <input type="email" id="customerEmail" name="customer_email" required>
                </div>
                
                <div class="form-group">
                    <label for="customerPhone">Phone Number</label>
                    <input type="tel" id="customerPhone" name="customer_phone" required>
                </div>
                
                <div class="form-group">
                    <label for="partySize">Party Size</label>
                    <select id="partySize" name="party_size" required>
                        <option value="">Select party size</option>
                        <option value="1">1 Person</option>
                        <option value="2">2 People</option>
                        <option value="3">3 People</option>
                        <option value="4">4 People</option>
                        <option value="5">5 People</option>
                        <option value="6">6 People</option>
                        <option value="7">7 People</option>
                        <option value="8">8+ People</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="bookingDate">Preferred Date</label>
                    <input type="date" id="bookingDate" name="booking_date" required>
                </div>
                
                <div class="form-group">
                    <label for="bookingTime">Preferred Time</label>
                    <select id="bookingTime" name="booking_time" required>
                        <option value="">Select time</option>
                        <option value="11:00">11:00 AM</option>
                        <option value="11:30">11:30 AM</option>
                        <option value="12:00">12:00 PM</option>
                        <option value="12:30">12:30 PM</option>
                        <option value="13:00">1:00 PM</option>
                        <option value="13:30">1:30 PM</option>
                        <option value="14:00">2:00 PM</option>
                        <option value="18:00">6:00 PM</option>
                        <option value="18:30">6:30 PM</option>
                        <option value="19:00">7:00 PM</option>
                        <option value="19:30">7:30 PM</option>
                        <option value="20:00">8:00 PM</option>
                        <option value="20:30">8:30 PM</option>
                        <option value="21:00">9:00 PM</option>
                    </select>
                </div>
                
                <div class="form-group full-width">
                    <label for="selectedItems">Pre-ordered Items</label>
                    <textarea id="selectedItems" name="selected_items" placeholder="Items will appear here when you add them from the menu above" readonly></textarea>
                </div>
                
                <div class="form-group full-width">
                    <label for="specialRequests">Special Requests</label>
                    <textarea id="specialRequests" name="special_requests" placeholder="Any dietary restrictions, allergies, or special requests?"></textarea>
                </div>
                
                <button type="submit" class="booking-btn">Book Table & Order</button>
            </form>
        </div>
    </section>

   

    

    <footer>
        <div class="center">
            copyright &copy; www.Mymeal.com. All rights reserved!
        </div>
    </footer>

    <!-- Success Modal -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3>Booking Confirmed!</h3>
            <p>Thank you for your booking. We'll send you a confirmation email shortly.</p>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById("menu-toggle");
        const navLinks = document.getElementById("nav-links");
        let selectedItems = [];
        let totalPrice = 0;

        // Set minimum date to today
        document.getElementById('bookingDate').min = new Date().toISOString().split('T')[0];

        toggleBtn.addEventListener("click", () => {
            navLinks.classList.toggle("show");
        });

        function scrollToSection(sectionId) {
            document.getElementById(sectionId).scrollIntoView({ 
                behavior: 'smooth' 
            });
        }

        function addToBooking(itemName, price) {
            selectedItems.push({name: itemName, price: price});
            totalPrice += price;
            updateBookingDisplay();
        }

        function updateBookingDisplay() {
            const itemsText = selectedItems.map(item => 
                `${item.name} - ₹${item.price}`
            ).join('\n');
            
            const totalText = `\n\nTotal: ₹${totalPrice}`;
            document.getElementById('selectedItems').value = itemsText + totalText;
        }

        // Handle form submission
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('total_price', totalPrice);
            
            fetch('process_booking.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    document.getElementById('successModal').style.display = 'block';
                    this.reset();
                    selectedItems = [];
                    totalPrice = 0;
                    updateBookingDisplay();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Booked');
            });
        });

        // Modal close functionality
        document.querySelector('.close').onclick = function() {
            document.getElementById('successModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('successModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>