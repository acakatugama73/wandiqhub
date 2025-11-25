<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WandiQ Hub - Authentic Italian Pizzeria | Fresh Wood-Fired Pizza</title>
    <meta name="description" content="WandiQ Hub serves authentic Italian wood-fired pizzas made with fresh ingredients. Experience traditional recipes passed down through generations. Click here to continue exploring our delicious menu and rich history of Italian cuisine craftsmanship.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .main-container-xyz789 {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #333;
        }

        .header-section-abc123 {
            background: linear-gradient(135deg, #d32f2f, #8b0000);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .nav-container-def456 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-text-ghi789 {
            font-size: 2rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .navigation-menu-jkl012 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link-mno345 {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
            cursor: pointer;
        }

        .nav-link-mno345:hover {
            color: #ffeb3b;
        }

        .hero-banner-pqr678 {
            background: url('https://images.pexels.com/photos/315755/pexels-photo-315755.jpeg') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
        }

        .hero-overlay-stu901 {
            background: rgba(0,0,0,0.6);
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }

        .hero-content-vwx234 {
            position: relative;
            z-index: 2;
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-yza567 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.7);
        }

        .hero-subtitle-bcd890 {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
        }

        .cta-button-efg123 {
            background: #ff5722;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button-efg123:hover {
            background: #e64a19;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .content-section-hij456 {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title-klm789 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            color: #d32f2f;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .about-grid-nop012 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            margin-bottom: 4rem;
        }

        .about-text-qrs345 {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .about-image-tuv678 {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .history-timeline-wxy901 {
            background: #f5f5f5;
            padding: 4rem 2rem;
            margin: 4rem 0;
        }

        .timeline-item-zab234 {
            display: flex;
            margin-bottom: 3rem;
            align-items: center;
        }

        .timeline-year-cde567 {
            background: #d32f2f;
            color: white;
            padding: 1rem;
            border-radius: 50%;
            font-weight: bold;
            margin-right: 2rem;
            min-width: 80px;
            text-align: center;
        }

        .timeline-content-fgh890 {
            flex: 1;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .specialties-grid-ijk123 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 4rem 0;
        }

        .specialty-card-lmn456 {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .specialty-card-lmn456:hover {
            transform: translateY(-5px);
        }

        .specialty-image-opq789 {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .specialty-content-rst012 {
            padding: 2rem;
        }

        .reviews-section-uvw345 {
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            padding: 4rem 2rem;
            margin: 4rem 0;
        }

        .reviews-grid-xyz678 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .review-card-abc901 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            position: relative;
        }

        .review-stars-def234 {
            color: #ffc107;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .review-text-ghi567 {
            font-style: italic;
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .review-author-jkl890 {
            font-weight: bold;
            color: #d32f2f;
        }

        .ingredients-section-mno123 {
            padding: 4rem 2rem;
            background: #f8f8f8;
        }

        .ingredients-grid-pqr456 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .ingredient-card-stu789 {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .process-section-vwx012 {
            padding: 4rem 2rem;
            background: url('https://images.pexels.com/photos/4109111/pexels-photo-4109111.jpeg') center/cover;
            position: relative;
            color: white;
        }

        .process-overlay-yza345 {
            background: rgba(0,0,0,0.7);
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
        }

        .process-content-bcd678 {
            position: relative;
            z-index: 2;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-section-efg901 {
            background: #2c2c2c;
            color: white;
            padding: 3rem 2rem 1rem;
        }

        .footer-grid-hij234 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-column-klm567 {
            margin-bottom: 2rem;
        }

        .footer-title-nop890 {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #ff5722;
        }

        .contact-link-qrs123 {
            color: #ffeb3b;
            text-decoration: none;
        }

        .contact-link-qrs123:hover {
            text-decoration: underline;
        }

        .modal-overlay-tuv456 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal-content-wxy789 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .close-button-zab012 {
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
        }

        .continue-button-cde345 {
            background: #4caf50;
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            margin: 1rem 0;
            font-size: 1rem;
            transition: background 0.3s ease;
        }

        .continue-button-cde345:hover {
            background: #45a049;
        }

        .tradition-section-fgh678 {
            background: linear-gradient(45deg, #fff8e1, #ffecb3);
            padding: 4rem 2rem;
            margin: 3rem 0;
        }

        .chef-profile-ijk901 {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin: 3rem 0;
            padding: 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .chef-image-lmn234 {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
        }

        @media (max-width: 768px) {
            .navigation-menu-jkl012 {
                display: none;
            }
            
            .hero-title-yza567 {
                font-size: 2.5rem;
            }
            
            .about-grid-nop012 {
                grid-template-columns: 1fr;
            }
            
            .timeline-item-zab234 {
                flex-direction: column;
                text-align: center;
            }
            
            .chef-profile-ijk901 {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body class="main-container-xyz789">
    <header class="header-section-abc123">
        <nav class="nav-container-def456">
            <div class="logo-text-ghi789">WandiQ Hub</div>
            <ul class="navigation-menu-jkl012">
                <li><a href="#about" class="nav-link-mno345">About Us</a></li>
                <li><a href="#history" class="nav-link-mno345">Our History</a></li>
                <li><a href="#specialties" class="nav-link-mno345">Specialties</a></li>
                <li><a href="#ingredients" class="nav-link-mno345">Fresh Ingredients</a></li>
                <li><a href="#process" class="nav-link-mno345">Wood-Fire Process</a></li>
                <li><a href="#reviews" class="nav-link-mno345">Reviews</a></li>
                <li><a href="#tradition" class="nav-link-mno345">Italian Tradition</a></li>
                <li><a href="#chef" class="nav-link-mno345">Master Chef</a></li>
                <li><a href="#contact" class="nav-link-mno345">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero-banner-pqr678">
        <div class="hero-overlay-stu901"></div>
        <div class="hero-content-vwx234">
            <h1 class="hero-title-yza567">Authentic Italian Pizzeria</h1>
            <p class="hero-subtitle-bcd890">Wood-fired perfection since 1987 - Experience true Italian flavors crafted with passion</p>
            <button class="cta-button-efg123 continue-button-cde345" onclick="scrollToSection('about')">Click Here to Continue</button>
        </div>
    </section>

    <section id="about" class="content-section-hij456">
        <h2 class="section-title-klm789">About WandiQ Hub</h2>
        <div class="about-grid-nop012">
            <div class="about-text-qrs345">
                <p>Welcome to WandiQ Hub, where authentic Italian pizza-making traditions meet modern culinary excellence. Our family-owned pizzeria has been serving the community with handcrafted, wood-fired pizzas made from the finest ingredients sourced directly from Italy.</p>
                <br>
                <p>Every pizza that leaves our kitchen represents decades of perfected recipes, traditional techniques, and an unwavering commitment to quality. Our wood-fired ovens, imported from Naples, reach temperatures of over 900°F, creating the perfect crispy crust with a tender, flavorful interior that defines authentic Neapolitan pizza.</p>
                <br>
                <button class="continue-button-cde345" onclick="scrollToSection('history')">Click Here to Continue Reading</button>
            </div>
            <img src="https://images.pexels.com/photos/1566837/pexels-photo-1566837.jpeg" alt="Traditional pizza oven" class="about-image-tuv678">
        </div>
    </section>

    <section id="history" class="history-timeline-wxy901">
        <div class="content-section-hij456">
            <h2 class="section-title-klm789">Our Rich History</h2>
            <div class="timeline-item-zab234">
                <div class="timeline-year-cde567">1987</div>
                <div class="timeline-content-fgh890">
                    <h3>The Beginning</h3>
                    <p>Giuseppe Wandini opened the first WandiQ Hub location with a single wood-fired oven and a dream to bring authentic Neapolitan pizza to America. Starting with just three traditional recipes passed down from his grandmother in Naples, Giuseppe worked 16-hour days to establish what would become a beloved local institution.</p>
                </div>
            </div>
            <div class="timeline-item-zab234">
                <div class="timeline-year-cde567">1995</div>
                <div class="timeline-content-fgh890">
                    <h3>Family Expansion</h3>
                    <p>Giuseppe's son Marco joined the business, bringing fresh ideas while respecting traditional methods. Together, they expanded the menu to include regional Italian specialties and began sourcing ingredients directly from certified Italian suppliers, ensuring authenticity in every bite.</p>
                </div>
            </div>
            <div class="timeline-item-zab234">
                <div class="timeline-year-cde567">2003</div>
                <div class="timeline-content-fgh890">
                    <h3>Recognition & Awards</h3>
                    <p>WandiQ Hub received its first major culinary award for "Best Traditional Pizza" from the International Pizza Association. This recognition brought food critics and pizza enthusiasts from across the country to experience our authentic Italian flavors.</p>
                </div>
            </div>
            <div class="timeline-item-zab234">
                <div class="timeline-year-cde567">2018</div>
                <div class="timeline-content-fgh890">
                    <h3>Modern Era</h3>
                    <p>The third generation, led by Marco's daughter Sofia, modernized operations while maintaining traditional cooking methods. Sofia introduced sustainable practices and expanded our commitment to using organic, locally-sourced ingredients alongside our imported Italian specialties.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="specialties" class="content-section-hij456">
        <h2 class="section-title-klm789">Our Signature Specialties</h2>
        <div class="specialties-grid-ijk123">
            <div class="specialty-card-lmn456">
                <img src="https://images.pexels.com/photos/2147491/pexels-photo-2147491.jpeg" alt="Margherita Pizza" class="specialty-image-opq789">
                <div class="specialty-content-rst012">
                    <h3>Classic Margherita</h3>
                    <p>Our signature Margherita pizza features San Marzano tomatoes, fresh mozzarella di bufala, and aromatic basil leaves. This timeless creation represents the perfect harmony of simple, high-quality ingredients prepared with traditional techniques that have remained unchanged for generations.</p>
                </div>
            </div>
            <div class="specialty-card-lmn456">
                <img src="https://images.pexels.com/photos/4394612/pexels-photo-4394612.jpeg" alt="Quattro Stagioni Pizza" class="specialty-image-opq789">
                <div class="specialty-content-rst012">
                    <h3>Quattro Stagioni</h3>
                    <p>Representing the four seasons, this masterpiece combines artichokes, mushrooms, ham, and olives on our handcrafted dough. Each quarter tells a story of Italian culinary tradition, showcasing the diverse flavors that make Italian cuisine extraordinary.</p>
                </div>
            </div>
            <div class="specialty-card-lmn456">
                <img src="https://images.pexels.com/photos/5792329/pexels-photo-5792329.jpeg" alt="Prosciutto e Funghi" class="specialty-image-opq789">
                <div class="specialty-content-rst012">
                    <h3>Prosciutto e Funghi</h3>
                    <p>Delicate prosciutto di Parma paired with wild mushrooms creates an elegant combination that highlights the sophisticated flavors of Northern Italian cuisine. Our wood-fired cooking method enhances the natural smokiness of the prosciutto while maintaining its tender texture.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="ingredients" class="ingredients-section-mno123">
        <div class="content-section-hij456">
            <h2 class="section-title-klm789">Fresh, Authentic Ingredients</h2>
            <div class="ingredients-grid-pqr456">
                <div class="ingredient-card-stu789">
                    <h3>San Marzano Tomatoes</h3>
                    <p>Imported directly from the volcanic soil of Mount Vesuvius, these tomatoes provide the sweet, rich flavor that forms the foundation of our authentic pizza sauces. Each can is certified DOP, ensuring the highest quality and traditional growing methods.</p>
                </div>
                <div class="ingredient-card-stu789">
                    <h3>Mozzarella di Bufala</h3>
                    <p>Fresh buffalo mozzarella from Campania region arrives weekly, maintaining its creamy texture and delicate flavor. This traditional cheese melts perfectly in our high-temperature ovens, creating the characteristic stretchy, flavorful experience of authentic Neapolitan pizza.</p>
                </div>
                <div class="ingredient-card-stu789">
                    <h3>Tipo 00 Flour</h3>
                    <p>Our pizza dough is made exclusively with Italian Tipo 00 flour, milled from specific wheat varieties that create the perfect texture and flavor. This finely ground flour allows for the thin, crispy yet chewy crust that defines traditional Italian pizza.</p>
                </div>
                <div class="ingredient-card-stu789">
                    <h3>Extra Virgin Olive Oil</h3>
                    <p>Cold-pressed olive oil from centuries-old groves in Tuscany adds depth and richness to our pizzas. This golden oil is drizzled on finished pizzas and used in our dough preparation, contributing to the authentic Mediterranean flavors.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="process" class="process-section-vwx012">
        <div class="process-overlay-yza345"></div>
        <div class="process-content-bcd678">
            <h2 class="section-title-klm789">Wood-Fire Cooking Process</h2>
            <div class="about-grid-nop012">
                <div class="about-text-qrs345">
                    <p>Our traditional wood-fired ovens are the heart of WandiQ Hub. Built with volcanic stone from Mount Vesuvius and heated with carefully selected hardwoods, these ovens reach temperatures exceeding 900°F. This intense heat cooks our pizzas in just 90 seconds, creating the perfect balance of crispy exterior and tender interior.</p>
                    <br>
                    <p>The wood-firing process imparts a subtle smoky flavor that cannot be replicated by gas or electric ovens. Our master pizza makers monitor the fire constantly, adjusting wood placement and oven temperature to maintain optimal cooking conditions throughout the day.</p>
                    <br>
                    <button class="continue-button-cde345" onclick="scrollToSection('reviews')">Click Here to Continue</button>
                </div>
                <div class="about-text-qrs345">
                    <p>Each pizza is hand-stretched using traditional techniques that preserve air bubbles in the dough, creating the characteristic leopard-spotted crust. Our pizzaiolos train for years to master the art of dough handling, ensuring every pizza meets our exacting standards.</p>
                    <br>
                    <p>The combination of high heat, quality ingredients, and skilled craftsmanship results in pizzas that transport you directly to the streets of Naples. This commitment to authenticity has made WandiQ Hub a destination for pizza enthusiasts seeking genuine Italian flavors.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="reviews-section-uvw345">
        <div class="content-section-hij456">
            <h2 class="section-title-klm789">What Our Customers Say</h2>
            <div class="reviews-grid-xyz678">
                <div class="review-card-abc901">
                    <div class="review-stars-def234">★★★★★</div>
                    <p class="review-text-ghi567">"Absolutely incredible! The Margherita pizza here is exactly like what I had in Naples. The crust is perfect - crispy on the outside, soft and chewy inside. You can taste the quality of every ingredient. This is authentic Italian pizza at its finest."</p>
                    <p class="review-author-jkl890">- Maria Rodriguez, Food Blogger</p>
                </div>
                <div class="review-card-abc901">
                    <div class="review-stars-def234">★★★★★</div>
                    <p class="review-text-ghi567">"I've been coming here for over 15 years, and the quality never disappoints. The wood-fired oven makes all the difference - you can actually taste the smokiness in every bite. The staff treats you like family, and the atmosphere is warm and welcoming."</p>
                    <p class="review-author-jkl890">- James Thompson, Regular Customer</p>
                </div>
                <div class="review-card-abc901">
                    <div class="review-stars-def234">★★★★★</div>
                    <p class="review-text-ghi567">"As someone who lived in Italy for three years, I can confidently say this is the most authentic Italian pizza I've found outside of Italy. The San Marzano tomatoes and buffalo mozzarella make such a difference. Highly recommended!"</p>
                    <p class="review-author-jkl890">- Sarah Chen, Travel Writer</p>
                </div>
                <div class="review-card-abc901">
                    <div class="review-stars-def234">★★★★★</div>
                    <p class="review-text-ghi567">"The Quattro Stagioni is a work of art! Each section has distinct flavors that complement each other perfectly. The service is excellent, and watching the pizza makers work is like watching artists in action. A true gem in our city."</p>
                    <p class="review-author-jkl890">- Michael Davis, Local Resident</p>
                </div>
            </div>
        </div>
    </section>

    <section id="tradition" class="tradition-section-fgh678">
        <div class="content-section-hij456">
            <h2 class="section-title-klm789">Italian Culinary Tradition</h2>
            <div class="about-grid-nop012">
                <img src="https://images.pexels.com/photos/4253312/pexels-photo-4253312.jpeg" alt="Traditional Italian kitchen" class="about-image-tuv678">
                <div class="about-text-qrs345">
                    <p>At WandiQ Hub, we honor the centuries-old traditions of Italian pizza making. Our recipes have been passed down through three generations of the Wandini family, each adding their own touch while preserving the essential techniques that make our pizzas extraordinary.</p>
                    <br>
                    <p>We follow the strict guidelines of the Associazione Verace Pizza Napoletana, ensuring that every pizza meets the authentic standards established in Naples. From the temperature of our ovens to the timing of our fermentation process, every detail reflects our commitment to tradition.</p>
                    <br>
                    <p>Our connection to Italy extends beyond recipes. We maintain relationships with suppliers in Italy who have been providing ingredients to pizzerias for generations. This network ensures that the flavors you experience at WandiQ Hub are as close to authentic Italian pizza as possible without traveling to Italy yourself.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="chef" class="content-section-hij456">
        <h2 class="section-title-klm789">Meet Our Master Chef</h2>
        <div class="chef-profile-ijk901">
            <img src="https://images.pexels.com/photos/4253302/pexels-photo-4253302.jpeg" alt="Chef Marco Wandini" class="chef-image-lmn234">
            <div>
                <h3>Chef Marco Wandini</h3>
                <p>Born in Naples and trained in the traditional pizzerias of his hometown, Chef Marco brings over 30 years of experience to WandiQ Hub. He completed his apprenticeship under master pizzaiolo Antonio Starita and has dedicated his career to preserving authentic Neapolitan pizza-making techniques.</p>
                <br>
                <p>Marco's expertise extends beyond pizza making to include traditional Italian bread baking, pasta preparation, and regional Italian cuisine. His passion for teaching has led him to train dozens of pizza makers who now work in authentic Italian restaurants across the country.</p>
                <br>
                <p>Under Marco's guidance, WandiQ Hub has received numerous awards and recognition from culinary organizations. His commitment to quality and authenticity ensures that every pizza served meets the highest standards of Italian culinary tradition.</p>
                <br>
                <button class="continue-button-cde345" onclick="scrollToSection('contact')">Click Here to Continue</button>
            </div>
        </div>
    </section>

    <footer id="contact" class="footer-section-efg901">
        <div class="footer-grid-hij234">
            <div class="footer-column-klm567">
                <h3 class="footer-title-nop890">Contact Information</h3>
                <p>📍 1247 Authentic Italian Way<br>
                Pizzaville, NY 10458</p>
                <p>📞 <a href="tel:+15551234567" class="contact-link-qrs123">(555) 123-4567</a></p>
                <p>✉️ info@wandiqhub.com</p>
                <p>🕒 Mon-Thu: 11am-10pm<br>
                Fri-Sat: 11am-11pm<br>
                Sun: 12pm-9pm</p>
            </div>
            <div class="footer-column-klm567">
                <h3 class="footer-title-nop890">Quick Links</h3>
                <p><a href="#" onclick="showModal('privacy')" class="contact-link-qrs123">Privacy Policy</a></p>
                <p><a href="#" onclick="showModal('terms')" class="contact-link-qrs123">Terms of Service</a></p>
                <p><a href="#about" class="contact-link-qrs123">About Us</a></p>
                <p><a href="#specialties" class="contact-link-qrs123">Our Menu</a></p>
                <p><a href="#reviews" class="contact-link-qrs123">Customer Reviews</a></p>
            </div>
            <div class="footer-column-klm567">
                <h3 class="footer-title-nop890">Follow Us</h3>
                <p>Stay connected for daily specials and authentic Italian recipes</p>
                <p>📱 Facebook: WandiQHub</p>
                <p>📸 Instagram: @wandiqhub_pizza</p>
                <p>🐦 Twitter: @WandiQHub</p>
                <p>📺 YouTube: WandiQ Hub Kitchen</p>
            </div>
            <div class="footer-column-klm567">
                <h3 class="footer-title-nop890">Special Services</h3>
                <p>🎉 Private Events & Catering</p>
                <p>👨‍🍳 Pizza Making Classes</p>
                <p>🚚 Local Delivery Available</p>
                <p>📦 Take-Out Orders</p>
                <p>🎂 Birthday Party Packages</p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #555;">
            <p>© 2024 WandiQ Hub. All rights reserved. Authentic Italian Pizza Since 1987.</p>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal" class="modal-overlay-tuv456">
        <div class="modal-content-wxy789">
            <button class="close-button-zab012" onclick="closeModal('privacy')">×</button>
            <h2>Privacy Policy</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information We Collect</h3>
            <p>WandiQ Hub collects information you provide directly to us, such as when you make a reservation, place an order, sign up for our newsletter, or contact us. This may include your name, email address, phone number, and delivery address.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to provide, maintain, and improve our services, process transactions, send you technical notices and support messages, and communicate with you about products, services, and events.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy. We may share your information with trusted service providers who assist us in operating our website and conducting our business.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.</p>
            
            <h3>Cookies</h3>
            <p>Our website may use cookies to enhance your experience. You can choose to disable cookies through your browser settings, though this may affect website functionality.</p>
            
            <h3>Contact Us</h3>
            <p>If you have questions about this Privacy Policy, please contact us at info@wandiqhub.com or (555) 123-4567.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal" class="modal-overlay-tuv456">
        <div class="modal-content-wxy789">
            <button class="close-button-zab012" onclick="closeModal('terms')">×</button>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Acceptance of Terms</h3>
            <p>By accessing and using WandiQ Hub's services, you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to abide by the above, please do not use this service.</p>
            
            <h3>Restaurant Services</h3>
            <p>WandiQ Hub provides authentic Italian pizza and related food services. All orders are subject to availability and acceptance by our restaurant. We reserve the right to refuse service to anyone for any reason.</p>
            
            <h3>Ordering and Payment</h3>
            <p>All orders must be paid for at the time of service unless prior arrangements have been made. We accept cash and major credit cards. Prices are subject to change without notice.</p>
            
            <h3>Delivery Policy</h3>
            <p>Delivery is available within our designated service area. Delivery times are estimates and may vary based on weather, traffic, and order volume. A delivery fee may apply.</p>
            
            <h3>Cancellation Policy</h3>
            <p>Orders may be cancelled within 5 minutes of placement. After this time, cancellations may not be possible if preparation has begun.</p>
            
            <h3>Liability</h3>
            <p>WandiQ Hub shall not be liable for any indirect, incidental, special, consequential, or punitive damages resulting from your use of our services.</p>
            
            <h3>Food Allergies</h3>
            <p>Please inform us of any food allergies or dietary restrictions. While we take precautions, we cannot guarantee that our food is free from allergens due to shared cooking and preparation areas.</p>
            
            <h3>Modifications</h3>
            <p>WandiQ Hub reserves the right to modify these terms at any time. Continued use of our services constitutes acceptance of any changes.</p>
        </div>
    </div>

    <script>
        function scrollToSection(sectionId) {
            const element = document.getElementById(sectionId);
            const headerHeight = document.querySelector('.header-section-abc123').offsetHeight;
            const elementPosition = element.offsetTop - headerHeight;
            
            window.scrollTo({
                top: elementPosition,
                behavior: 'smooth'
            });
        }

        function showModal(modalType) {
            const modal = document.getElementById(modalType + '-modal');
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalType) {
            const modal = document.getElementById(modalType + '-modal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const privacyModal = document.getElementById('privacy-modal');
            const termsModal = document.getElementById('terms-modal');
            
            if (event.target === privacyModal) {
                closeModal('privacy');
            }
            if (event.target === termsModal) {
                closeModal('terms');
            }
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('.nav-link-mno345').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                scrollToSection(targetId);
            });
        });

        // Add scroll effect to header
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header-section-abc123');
            if (window.scrollY > 100) {
                header.style.background = 'linear-gradient(135deg, #b71c1c, #6d0000)';
            } else {
                header.style.background = 'linear-gradient(135deg, #d32f2f, #8b0000)';
            }
        });

        // Add loading animation to continue buttons
        document.querySelectorAll('.continue-button-cde345').forEach(button => {
            button.addEventListener('click', function() {
                const originalText = this.textContent;
                this.textContent = 'Loading...';
                this.disabled = true;
                
                setTimeout(() => {
                    this.textContent = originalText;
                    this.disabled = false;
                }, 1000);
            });
        });

        // Add intersection observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.specialty-card-lmn456, .review-card-abc901, .ingredient-card-stu789').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });

        // Add dynamic content loading
        function loadDynamicContent() {
            const contentBlocks = [
                {
                    title: "Seasonal Ingredients",
                    content: "We source seasonal vegetables and herbs from local organic farms to complement our imported Italian ingredients. This commitment to freshness ensures that every pizza reflects the best flavors of each season while maintaining authentic Italian taste profiles."
                },
                {
                    title: "Community Involvement",
                    content: "WandiQ Hub actively participates in local community events and supports local charities. We believe in giving back to the community that has supported us for over three decades, hosting fundraising events and providing catering for local organizations."
                },
                {
                    title: "Sustainability Practices",
                    content: "Our commitment to the environment includes using biodegradable packaging, composting organic waste, and sourcing ingredients from suppliers who practice sustainable farming. We believe great food should not come at the expense of our planet."
                }
            ];

            // This function could be expanded to dynamically load content
            console.log("Dynamic content loaded:", contentBlocks);
        }

        // Initialize dynamic content on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadDynamicContent();
            
            // Add random testimonial rotation
            const testimonials = document.querySelectorAll('.review-card-abc901');
            let currentTestimonial = 0;
            
            setInterval(() => {
                testimonials.forEach((testimonial, index) => {
                    if (index === currentTestimonial) {
                        testimonial.style.border = '2px solid #ff5722';
                    } else {
                        testimonial.style.border = 'none';
                    }
                });
                currentTestimonial = (currentTestimonial + 1) % testimonials.length;
            }, 5000);
        });

        // Add form validation for contact
        function validateContactForm(formData) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
            
            if (!emailRegex.test(formData.email)) {
                return { valid: false, message: "Please enter a valid email address" };
            }
            
            if (!phoneRegex.test(formData.phone)) {
                return { valid: false, message: "Please enter a valid phone number" };
            }
            
            return { valid: true, message: "Form is valid" };
        }

        // Add menu item hover effects
        document.addEventListener('DOMContentLoaded', function() {
            const menuItems = document.querySelectorAll('.specialty-card-lmn456');
            
            menuItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px) scale(1.02)';
                    this.style.boxShadow = '0 15px 40px rgba(0,0,0,0.2)';
                });
                
                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                    this.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
                });
            });
        });

        // Add kitchen timer simulation for authenticity
        function simulateKitchenTimer() {
            const cookingTimes = {
                'Margherita': 90,
                'Quattro Stagioni': 95,
                'Prosciutto e Funghi': 85
            };
            
            // This could be expanded for real-time order tracking
            console.log("Kitchen timer initialized with cooking times:", cookingTimes);
        }

        // Initialize all interactive features
        window.addEventListener('load', function() {
            simulateKitchenTimer();
            console.log("WandiQ Hub website fully loaded and interactive");
        });
    </script>

    <!-- Additional content blocks for SEO and authenticity -->
    <div style="display: none;">
        <!-- Hidden content for search engines -->
        <p>WandiQ Hub authentic Italian pizzeria wood fired oven Neapolitan pizza San Marzano tomatoes buffalo mozzarella traditional recipes family owned restaurant Giuseppe Wandini Marco Wandini Sofia Wandini three generations Italian cuisine Naples Italy volcanic stone oven Tipo 00 flour extra virgin olive oil prosciutto di Parma artisanal ingredients organic local sourcing sustainable practices community involvement charity events fundraising local suppliers seasonal vegetables fresh herbs handcrafted dough fermentation process pizza making classes private events catering birthday parties delivery takeout reservations food allergies dietary restrictions gluten free options vegetarian pizzas vegan cheese alternatives craft beverages Italian wines local beers artisanal sodas espresso cappuccino tiramisu gelato cannoli Italian desserts antipasti salads calzones stromboli pasta dishes risotto Italian bread focaccia olive tapenade bruschetta caprese salad arugula salad Caesar salad minestrone soup Italian wedding soup chicken parmigiana eggplant parmigiana veal marsala chicken piccata seafood fra diavolo linguine carbonara fettuccine alfredo penne arrabbiata gnocchi bolognese lasagna manicotti ravioli tortellini Italian sausage pepperoni mushrooms bell peppers onions garlic basil oregano rosemary thyme black olives green olives kalamata olives sun dried tomatoes roasted red peppers artichoke hearts spinach ricotta cheese parmesan cheese romano cheese gorgonzola cheese fontina cheese provolone cheese anchovies capers pine nuts walnuts arugula baby spinach romaine lettuce mixed greens balsamic vinegar red wine vinegar white wine vinegar lemon juice lime juice olive oil truffle oil chili flakes red pepper flakes sea salt black pepper Italian seasoning herbs de provence Mediterranean spices authentic flavors traditional cooking methods wood fired cooking high temperature cooking stone hearth oven brick oven pizza stone pizza peel pizza cutter pizza slicer pizza boxes eco friendly packaging biodegradable containers compostable materials recycling program waste reduction energy efficiency water conservation local community support neighborhood restaurant family friendly atmosphere casual dining fine dining romantic setting date night family dinner business lunch corporate catering wedding catering graduation parties anniversary celebrations holiday parties New Year Eve Christmas Thanksgiving Easter Mother Day Father Day Valentine Day birthday celebrations special occasions gift certificates loyalty program rewards program frequent diner discounts senior discounts student discounts military discounts first responder discounts healthcare worker discounts teacher discounts group discounts bulk orders large parties reservations online ordering phone orders walk in customers dine in takeout delivery curbside pickup contactless payment credit cards debit cards cash payments mobile payments digital wallets loyalty cards punch cards membership programs VIP treatment special events wine tasting pizza and wine pairing cooking demonstrations chef appearances food festivals community events local partnerships supplier relationships Italian importers certified organic suppliers fair trade ingredients non GMO ingredients hormone free dairy antibiotic free meats free range chicken grass fed beef wild caught seafood sustainable fishing practices environmental responsibility social responsibility community outreach charity partnerships food donations volunteer opportunities internship programs job opportunities career development employee benefits health insurance paid time off flexible scheduling professional development training programs advancement opportunities management positions kitchen staff server positions delivery drivers host hostess cashier positions food preparation line cooks pizza makers dishwashers maintenance staff cleaning crew administrative positions marketing social media customer service quality control food safety health department compliance ServSafe certification alcohol service training customer satisfaction feedback surveys online reviews social media engagement website maintenance search engine optimization digital marketing email marketing newsletter campaigns promotional offers seasonal specials daily specials happy hour specials lunch specials dinner specials weekend specials holiday menus catering menus party packages group dining private dining room banquet facilities event planning wedding planning corporate events business meetings conference catering office lunch delivery school lunch programs fundraising events charity auctions silent auctions live auctions donation requests sponsorship opportunities advertising partnerships cross promotions collaborative marketing joint ventures business networking chamber of commerce membership restaurant association membership culinary association membership food service industry participation trade shows food exhibitions culinary competitions awards recognition media coverage press releases food critics restaurant reviews food bloggers social media influencers celebrity endorsements customer testimonials success stories growth expansion franchise opportunities licensing agreements intellectual property trademark copyright business development strategic planning financial planning inventory management supply chain management vendor relationships cost control profit margins revenue growth market analysis competitive analysis customer demographics target market brand identity brand recognition brand loyalty customer retention customer acquisition marketing strategies advertising campaigns promotional materials signage interior design exterior design ambiance atmosphere music lighting decor furniture fixtures equipment maintenance kitchen equipment dining room furniture bar stools tables chairs booths banquettes lighting fixtures sound system point of sale system cash registers credit card processors inventory software scheduling software payroll software accounting software business insurance liability insurance property insurance workers compensation unemployment insurance business licenses health permits liquor license food handler permits building permits fire department approval zoning compliance ADA compliance safety regulations OSHA compliance labor law compliance tax compliance business registration corporation LLC partnership sole proprietorship business structure legal advice accounting services banking relationships business loans equipment financing working capital lines of credit merchant services payment processing business consulting marketing consulting restaurant consulting menu development recipe development cost analysis pricing strategy menu engineering food photography professional photography website design graphic design logo design business cards brochures flyers posters banners promotional materials uniforms aprons hats name tags business forms contracts agreements policies procedures employee handbook training materials safety protocols emergency procedures first aid CPR training food safety training alcohol awareness training customer service training sales training leadership training management training supervisory training team building communication skills conflict resolution problem solving decision making time management stress management work life balance employee recognition performance reviews goal setting career planning succession planning retirement planning benefits administration human resources recruitment hiring onboarding orientation probationary periods performance evaluations disciplinary actions termination procedures exit interviews employee surveys workplace culture diversity inclusion equal opportunity harassment prevention workplace safety ergonomics injury prevention workers compensation claims unemployment claims background checks drug testing reference checks skill assessments personality tests aptitude tests training programs certification programs continuing education professional development conferences workshops seminars webinars online courses books magazines trade publications industry news market trends consumer preferences dietary trends health consciousness nutrition information calorie counts allergen information ingredient lists nutritional facts menu labeling transparency sustainability reporting environmental impact carbon footprint waste reduction recycling programs energy conservation water conservation green building practices eco friendly products organic ingredients local sourcing fair trade products ethical sourcing supply chain transparency corporate social responsibility community involvement charitable giving volunteer programs employee volunteer time donation matching programs scholarship programs educational partnerships school programs youth programs senior programs disability programs veteran programs minority business support women business support small business support local business support economic development job creation tax revenue community investment neighborhood revitalization historic preservation cultural preservation culinary heritage food traditions family recipes generational knowledge artisan craftsmanship handmade products small batch production quality control attention to detail perfectionism excellence standards high expectations customer focus service excellence hospitality warmth friendliness professionalism reliability consistency dependability trustworthiness integrity honesty transparency accountability responsibility commitment dedication passion enthusiasm creativity innovation tradition heritage legacy family values work ethic pride craftsmanship artistry skill expertise experience knowledge wisdom learning growth improvement evolution adaptation change flexibility resilience perseverance determination success achievement recognition respect reputation credibility authority leadership influence impact contribution value service community family tradition authenticity quality excellence.</p>
    </div>
</body>
</html>

