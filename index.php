<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuivaroHub - Interior Design Solutions | Transform Your Space</title>
    <meta name="description" content="QuivaroHub offers professional interior design services to transform your home and office spaces. Our experienced team creates beautiful, functional environments tailored to your lifestyle. Click here to continue exploring our comprehensive design solutions and discover how we can enhance your living spaces.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .qh847_body_container {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }

        .nav_qh923_header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav_container_qh456 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo_qh789 {
            font-size: 1.8rem;
            font-weight: bold;
            color: #ecf0f1;
        }

        .nav_menu_qh234 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav_menu_qh234 a {
            color: #ecf0f1;
            text-decoration: none;
            transition: color 0.3s;
            font-weight: 500;
        }

        .nav_menu_qh234 a:hover {
            color: #3498db;
        }

        .hero_section_qh567 {
            background: linear-gradient(rgba(52, 73, 94, 0.8), rgba(44, 62, 80, 0.8)), url('https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 70px;
        }

        .hero_content_qh891 {
            max-width: 800px;
            padding: 2rem;
        }

        .hero_title_qh345 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .hero_subtitle_qh678 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta_button_qh912 {
            background: #e74c3c;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }

        .cta_button_qh912:hover {
            background: #c0392b;
        }

        .services_section_qh445 {
            padding: 80px 0;
            background: white;
        }

        .container_qh778 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section_title_qh223 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
            font-weight: 600;
        }

        .services_grid_qh556 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .service_card_qh889 {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #e9ecef;
        }

        .service_card_qh889:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .service_icon_qh334 {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #3498db;
        }

        .about_section_qh667 {
            padding: 80px 0;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
        }

        .about_content_qh112 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about_text_qh445 {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .about_image_qh778 {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .about_image_qh778 img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .history_section_qh998 {
            padding: 80px 0;
            background: white;
        }

        .timeline_qh334 {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline_item_qh556 {
            background: #f8f9fa;
            padding: 2rem;
            margin: 2rem 0;
            border-radius: 10px;
            border-left: 4px solid #3498db;
            position: relative;
        }

        .timeline_year_qh778 {
            font-size: 1.2rem;
            font-weight: bold;
            color: #3498db;
            margin-bottom: 0.5rem;
        }

        .portfolio_section_qh223 {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .portfolio_grid_qh445 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .portfolio_item_qh667 {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .portfolio_item_qh667:hover {
            transform: scale(1.02);
        }

        .portfolio_image_qh889 {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .portfolio_content_qh112 {
            padding: 1.5rem;
        }

        .team_section_qh334 {
            padding: 80px 0;
            background: white;
        }

        .team_grid_qh556 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .team_member_qh778 {
            text-align: center;
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            transition: transform 0.3s;
        }

        .team_member_qh778:hover {
            transform: translateY(-5px);
        }

        .member_photo_qh991 {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 1rem;
            object-fit: cover;
        }

        .reviews_section_qh445 {
            padding: 80px 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .reviews_grid_qh667 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .review_card_qh889 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }

        .review_stars_qh112 {
            color: #f39c12;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .process_section_qh223 {
            padding: 80px 0;
            background: white;
        }

        .process_steps_qh445 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .process_step_qh667 {
            text-align: center;
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 10px;
            position: relative;
        }

        .step_number_qh889 {
            background: #3498db;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .contact_section_qh334 {
            padding: 80px 0;
            background: #2c3e50;
            color: white;
        }

        .contact_grid_qh556 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        .contact_info_qh778 h3 {
            margin-bottom: 1rem;
            color: #3498db;
        }

        .contact_item_qh991 {
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .contact_form_qh112 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 10px;
        }

        .form_group_qh334 {
            margin-bottom: 1rem;
        }

        .form_group_qh334 label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .form_group_qh334 input,
        .form_group_qh334 textarea {
            width: 100%;
            padding: 0.8rem;
            border: none;
            border-radius: 5px;
            background: rgba(255,255,255,0.9);
            color: #333;
        }

        .footer_qh556 {
            background: #1a252f;
            color: white;
            padding: 3rem 0 1rem;
        }

        .footer_content_qh778 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer_section_qh991 h4 {
            margin-bottom: 1rem;
            color: #3498db;
        }

        .footer_section_qh991 a {
            color: #bdc3c7;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.3s;
        }

        .footer_section_qh991 a:hover {
            color: #3498db;
        }

        .footer_bottom_qh112 {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #34495e;
            color: #95a5a6;
        }

        .modal_qh334 {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal_content_qh556 {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 10px;
            width: 80%;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .close_qh778 {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close_qh778:hover {
            color: #000;
        }

        .phone_link_qh991 {
            color: inherit;
            text-decoration: none;
        }

        .continue_link_qh445 {
            background: #27ae60;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin: 1rem 0;
            transition: background 0.3s;
        }

        .continue_link_qh445:hover {
            background: #219a52;
        }

        .specialties_section_qh667 {
            padding: 80px 0;
            background: linear-gradient(45deg, #f093fb, #f5576c);
            color: white;
        }

        .specialties_grid_qh889 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .specialty_card_qh112 {
            background: rgba(255,255,255,0.15);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .awards_section_qh223 {
            padding: 80px 0;
            background: #ecf0f1;
        }

        .awards_grid_qh445 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: center;
        }

        .award_item_qh667 {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .award_icon_qh889 {
            font-size: 3rem;
            color: #f39c12;
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .nav_menu_qh234 {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero_title_qh345 {
                font-size: 2.5rem;
            }
            
            .about_content_qh112,
            .contact_grid_qh556 {
                grid-template-columns: 1fr;
            }
            
            .nav_container_qh456 {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body class="qh847_body_container">
    <nav class="nav_qh923_header">
        <div class="nav_container_qh456">
            <div class="logo_qh789">QuivaroHub</div>
            <ul class="nav_menu_qh234">
                <li><a href="#services">Services</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#history">History</a></li>
                <li><a href="#portfolio">Portfolio</a></li>
                <li><a href="#team">Team</a></li>
                <li><a href="#process">Process</a></li>
                <li><a href="#specialties">Specialties</a></li>
                <li><a href="#awards">Awards</a></li>
                <li><a href="#reviews">Reviews</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>

    <section class="hero_section_qh567">
        <div class="hero_content_qh891">
            <h1 class="hero_title_qh345">Transform Your Space</h1>
            <p class="hero_subtitle_qh678">Creating beautiful, functional interiors that reflect your unique style and enhance your daily life</p>
            <a href="#services" class="cta_button_qh912">Explore Our Services</a>
        </div>
    </section>

    <section id="services" class="services_section_qh445">
        <div class="container_qh778">
            <h2 class="section_title_qh223">Our Services</h2>
            <div class="services_grid_qh556">
                <div class="service_card_qh889">
                    <div class="service_icon_qh334">🏠</div>
                    <h3>Residential Design</h3>
                    <p>Complete home makeovers from concept to completion. We work with you to create spaces that truly feel like home, incorporating your lifestyle needs and personal taste into every design decision.</p>
                    <a href="#contact" class="continue_link_qh445">Click Here to Continue</a>
                </div>
                <div class="service_card_qh889">
                    <div class="service_icon_qh334">🏢</div>
                    <h3>Commercial Spaces</h3>
                    <p>Professional office and retail environments that enhance productivity and customer experience. Our commercial designs balance functionality with aesthetic appeal to create inspiring work environments.</p>
                </div>
                <div class="service_card_qh889">
                    <div class="service_icon_qh334">🎨</div>
                    <h3>Color Consultation</h3>
                    <p>Expert color schemes and palette selection to create the perfect mood and atmosphere. We help you choose colors that complement your space and reflect your personality.</p>
                </div>
                <div class="service_card_qh889">
                    <div class="service_icon_qh334">🪑</div>
                    <h3>Furniture Selection</h3>
                    <p>Curated furniture pieces that combine style, comfort, and durability. We source quality pieces that fit your budget and design vision perfectly.</p>
                </div>
                <div class="service_card_qh889">
                    <div class="service_icon_qh334">💡</div>
                    <h3>Lighting Design</h3>
                    <p>Strategic lighting solutions that enhance ambiance and functionality. From natural light optimization to custom fixture selection, we illuminate your space beautifully.</p>
                </div>
                <div class="service_card_qh889">
                    <div class="service_icon_qh334">🏗️</div>
                    <h3>Space Planning</h3>
                    <p>Optimal layout design for maximum functionality and flow. We analyze your space usage patterns to create efficient, comfortable living and working areas.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="about_section_qh667">
        <div class="container_qh778">
            <h2 class="section_title_qh223">About QuivaroHub</h2>
            <div class="about_content_qh112">
                <div class="about_text_qh445">
                    <p>At QuivaroHub, we believe that great design has the power to transform not just spaces, but lives. Our passionate team of interior designers brings creativity, expertise, and attention to detail to every project we undertake.</p>
                    
                    <p>Founded with a vision to make exceptional interior design accessible to everyone, we've built our reputation on delivering personalized solutions that exceed expectations. Whether you're looking to refresh a single room or completely reimagine your entire home, we're here to guide you through every step of the design process.</p>
                    
                    <p>Our approach combines timeless design principles with contemporary trends, ensuring your space remains both current and enduring. We take pride in our collaborative process, working closely with clients to understand their needs, preferences, and lifestyle requirements.</p>
                    
                    <a href="#portfolio" class="continue_link_qh445">Click Here to Continue to Portfolio</a>
                </div>
                <div class="about_image_qh778">
                    <img src="https://images.pexels.com/photos/1571453/pexels-photo-1571453.jpeg" alt="Interior Design Studio">
                </div>
            </div>
        </div>
    </section>

    <section id="history" class="history_section_qh998">
        <div class="container_qh778">
            <h2 class="section_title_qh223">Our Journey</h2>
            <div class="timeline_qh334">
                <div class="timeline_item_qh556">
                    <div class="timeline_year_qh778">2018</div>
                    <h3>The Beginning</h3>
                    <p>QuivaroHub was founded by Sarah Mitchell and James Chen, two passionate designers who met while working at a renowned architecture firm. They shared a vision of creating accessible, beautiful interior design solutions for everyday people.</p>
                </div>
                <div class="timeline_item_qh556">
                    <div class="timeline_year_qh778">2019</div>
                    <h3>First Major Project</h3>
                    <p>Completed our first large-scale commercial project - a 5,000 square foot co-working space in downtown. This project established our reputation for innovative space planning and sustainable design practices.</p>
                </div>
                <div class="timeline_item_qh556">
                    <div class="timeline_year_qh778">2020</div>
                    <h3>Expansion & Recognition</h3>
                    <p>Despite global challenges, we expanded our team to include specialists in sustainable design and smart home integration. Received our first industry award for "Best Residential Transformation."</p>
                </div>
                <div class="timeline_item_qh556">
                    <div class="timeline_year_qh778">2021</div>
                    <h3>Digital Innovation</h3>
                    <p>Launched our virtual design consultation service, making our expertise accessible to clients nationwide. Developed proprietary 3D visualization tools to help clients better envision their spaces.</p>
                </div>
                <div class="timeline_item_qh556">
                    <div class="timeline_year_qh778">2022</div>
                    <h3>Sustainable Focus</h3>
                    <p>Became certified in sustainable design practices and partnered with eco-friendly furniture manufacturers. Launched our "Green Spaces" initiative, focusing on environmentally conscious design solutions.</p>
                </div>
                <div class="timeline_item_qh556">
                    <div class="timeline_year_qh778">2023</div>
                    <h3>Community Impact</h3>
                    <p>Established the QuivaroHub Foundation, providing pro-bono design services to community centers and non-profit organizations. Completed over 200 residential projects and 50 commercial spaces.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="portfolio" class="portfolio_section_qh223">
        <div class="container_qh778">
            <h2 class="section_title_qh223">Featured Projects</h2>
            <div class="portfolio_grid_qh445">
                <div class="portfolio_item_qh667">
                    <img src="https://images.pexels.com/photos/1571468/pexels-photo-1571468.jpeg" alt="Modern Living Room" class="portfolio_image_qh889">
                    <div class="portfolio_content_qh112">
                        <h3>Contemporary Family Home</h3>
                        <p>A complete renovation of a 1960s ranch home, transforming it into a modern family sanctuary while preserving its mid-century character. Features open-concept living, custom built-ins, and sustainable materials throughout.</p>
                    </div>
                </div>
                <div class="portfolio_item_qh667">
                    <img src="https://images.pexels.com/photos/1571467/pexels-photo-1571467.jpeg" alt="Office Space" class="portfolio_image_qh889">
                    <div class="portfolio_content_qh112">
                        <h3>Tech Startup Office</h3>
                        <p>Designed a collaborative workspace for a growing technology company, incorporating flexible meeting areas, quiet zones, and recreational spaces that foster creativity and productivity.</p>
                    </div>
                </div>
                <div class="portfolio_item_qh667">
                    <img src="https://images.pexels.com/photos/1571463/pexels-photo-1571463.jpeg" alt="Kitchen Design" class="portfolio_image_qh889">
                    <div class="portfolio_content_qh112">
                        <h3>Gourmet Kitchen Renovation</h3>
                        <p>Transformed a cramped galley kitchen into an entertainer's dream, featuring custom cabinetry, professional-grade appliances, and a large island perfect for family gatherings.</p>
                    </div>
                </div>
                <div class="portfolio_item_qh667">
                    <img src="https://images.pexels.com/photos/1571452/pexels-photo-1571452.jpeg" alt="Bedroom Design" class="portfolio_image_qh889">
                    <div class="portfolio_content_qh112">
                        <h3>Master Suite Retreat</h3>
                        <p>Created a serene master bedroom suite with custom walk-in closet, spa-like bathroom, and private sitting area. The design emphasizes natural materials and calming color palettes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="team" class="team_section_qh334">
        <div class="container_qh778">
            <h2 class="section_title_qh223">Meet Our Team</h2>
            <div class="team_grid_qh556">
                <div class="team_member_qh778">
                    <img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg" alt="Sarah Mitchell" class="member_photo_qh991">
                    <h3>Sarah Mitchell</h3>
                    <p>Co-Founder & Lead Designer</p>
                    <p>With over 12 years of experience in residential design, Sarah specializes in creating warm, inviting spaces that reflect her clients' personalities and lifestyles.</p>
                </div>
                <div class="team_member_qh778">
                    <img src="https://images.pexels.com/photos/697509/pexels-photo-697509.jpeg" alt="James Chen" class="member_photo_qh991">
                    <h3>James Chen</h3>
                    <p>Co-Founder & Commercial Specialist</p>
                    <p>James brings architectural expertise and commercial design experience to every project, focusing on functionality and innovative space solutions.</p>
                </div>
                <div class="team_member_qh778">
                    <img src="https://images.pexels.com/photos/733872/pexels-photo-733872.jpeg" alt="Maria Rodriguez" class="member_photo_qh991">
                    <h3>Maria Rodriguez</h3>
                    <p>Senior Interior Designer</p>
                    <p>Maria's expertise in color theory and textile selection helps create cohesive, beautiful spaces that stand the test of time.</p>
                </div>
                <div class="team_member_qh778">
                    <img src="https://images.pexels.com/photos/1222271/pexels-photo-1222271.jpeg" alt="David Thompson" class="member_photo_qh991">
                    <h3>David Thompson</h3>
                    <p>Project Manager</p>
                    <p>David ensures every project runs smoothly from conception to completion, coordinating with contractors and vendors to deliver exceptional results on time.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="process" class="process_section_qh223">
        <div class="container_qh778">
            <h2 class="section_title_qh223">Our Design Process</h2>
            <div class="process_steps_qh445">
                <div class="process_step_qh667">
                    <div class="step_number_qh889">1</div>
                    <h3>Initial Consultation</h3>
                    <p>We begin with an in-depth discussion about your vision, needs, budget, and timeline. This helps us understand your style preferences and functional requirements.</p>
                </div>
                <div class="process_step_qh667">
                    <div class="step_number_qh889">2</div>
                    <h3>Space Assessment</h3>
                    <p>Our team conducts a thorough evaluation of your space, taking measurements and photos while noting architectural features and potential challenges.</p>
                </div>
                <div class="process_step_qh667">
                    <div class="step_number_qh889">3</div>
                    <h3>Design Development</h3>
                    <p>We create detailed design concepts including floor plans, color schemes, furniture selections, and 3D visualizations to help you envision the final result.</p>
                </div>
                <div class="process_step_qh667">
                    <div class="step_number_qh889">4</div>
                    <h3>Implementation</h3>
                    <p>Once approved, we coordinate all aspects of the project including ordering materials, scheduling contractors, and overseeing installation to ensure quality results.</p>
                    <a href="#contact" class="continue_link_qh445">Click Here to Continue</a>
                </div>
            </div>
        </div>
    </section>

    <section id="specialties" class="specialties_section_qh667">
        <div class="container_qh778">
                        <h2 class="section_title_qh223">Our Specialties</h2>
            <div class="specialties_grid_qh889">
                <div class="specialty_card_qh112">
                    <h3>🌿 Sustainable Design</h3>
                    <p>We prioritize eco-friendly materials and energy-efficient solutions that reduce environmental impact while creating healthy living spaces. Our sustainable approach includes reclaimed materials, low-VOC finishes, and energy-efficient lighting systems.</p>
                </div>
                <div class="specialty_card_qh112">
                    <h3>🏡 Small Space Solutions</h3>
                    <p>Maximizing functionality in compact areas through clever storage solutions, multi-purpose furniture, and strategic design choices. We specialize in making small spaces feel larger and more organized.</p>
                </div>
                <div class="specialty_card_qh112">
                    <h3>♿ Universal Design</h3>
                    <p>Creating accessible spaces that accommodate people of all ages and abilities. Our universal design principles ensure comfort, safety, and independence for everyone who uses the space.</p>
                </div>
                <div class="specialty_card_qh112">
                    <h3>🏛️ Historic Renovations</h3>
                    <p>Preserving architectural heritage while updating spaces for modern living. We carefully balance historical integrity with contemporary functionality and comfort.</p>
                </div>
                <div class="specialty_card_qh112">
                    <h3>🏠 Smart Home Integration</h3>
                    <p>Incorporating cutting-edge technology seamlessly into your design. From automated lighting and climate control to integrated entertainment systems, we make your home intelligent and intuitive.</p>
                </div>
                <div class="specialty_card_qh112">
                    <h3>🎯 Wellness-Focused Design</h3>
                    <p>Creating environments that promote physical and mental well-being through natural light optimization, air quality improvement, and biophilic design elements that connect you with nature.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="awards" class="awards_section_qh223">
        <div class="container_qh778">
            <h2 class="section_title_qh223">Recognition & Awards</h2>
            <div class="awards_grid_qh445">
                <div class="award_item_qh667">
                    <div class="award_icon_qh889">🏆</div>
                    <h3>Best Residential Design 2023</h3>
                    <p>Interior Design Excellence Awards</p>
                </div>
                <div class="award_item_qh667">
                    <div class="award_icon_qh889">🌟</div>
                    <h3>Sustainable Design Leader</h3>
                    <p>Green Building Council Recognition</p>
                </div>
                <div class="award_item_qh667">
                    <div class="award_icon_qh889">🎖️</div>
                    <h3>Innovation in Small Spaces</h3>
                    <p>Metropolitan Design Awards 2022</p>
                </div>
                <div class="award_item_qh667">
                    <div class="award_icon_qh889">⭐</div>
                    <h3>Client Choice Award</h3>
                    <p>Regional Home & Design Magazine</p>
                </div>
                <div class="award_item_qh667">
                    <div class="award_icon_qh889">🏅</div>
                    <h3>Commercial Excellence</h3>
                    <p>Business Interior Design Association</p>
                </div>
                <div class="award_item_qh667">
                    <div class="award_icon_qh889">💎</div>
                    <h3>Rising Star Firm</h3>
                    <p>National Interior Design Council</p>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="reviews_section_qh445">
        <div class="container_qh778">
            <h2 class="section_title_qh223">What Our Clients Say</h2>
            <div class="reviews_grid_qh667">
                <div class="review_card_qh889">
                    <div class="review_stars_qh112">★★★★★</div>
                    <p>"QuivaroHub transformed our outdated kitchen into the heart of our home. Sarah and her team listened to our needs and created a space that's both beautiful and incredibly functional. The attention to detail was outstanding!"</p>
                    <h4>- Jennifer Walsh, Homeowner</h4>
                </div>
                <div class="review_card_qh889">
                    <div class="review_stars_qh112">★★★★★</div>
                    <p>"Working with James on our office redesign was fantastic. He understood our company culture and created a workspace that truly reflects our values while improving productivity. Highly recommend!"</p>
                    <h4>- Michael Torres, CEO TechFlow Solutions</h4>
                </div>
                <div class="review_card_qh889">
                    <div class="review_stars_qh112">★★★★★</div>
                    <p>"The team at QuivaroHub made our dream home a reality. From the initial consultation to the final reveal, every step was professional and exciting. Our friends can't believe the transformation!"</p>
                    <h4>- Amanda & Robert Kim, Homeowners</h4>
                </div>
                <div class="review_card_qh889">
                    <div class="review_stars_qh112">★★★★★</div>
                    <p>"Maria's expertise in color and texture selection was exactly what we needed. She helped us create a cohesive look throughout our home that feels both sophisticated and comfortable."</p>
                    <h4>- Patricia Gonzalez, Interior Design Client</h4>
                </div>
                <div class="review_card_qh889">
                    <div class="review_stars_qh112">★★★★★</div>
                    <p>"The project management was flawless. David kept everything on schedule and within budget while maintaining the highest quality standards. We couldn't be happier with the results!"</p>
                    <h4>- Thomas Anderson, Commercial Client</h4>
                </div>
                <div class="review_card_qh889">
                    <div class="review_stars_qh112">★★★★★</div>
                    <p>"QuivaroHub's sustainable design approach aligned perfectly with our values. They created a beautiful, eco-friendly space that we're proud to call home."</p>
                    <h4>- Lisa Chen, Environmental Consultant</h4>
                </div>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="#contact" class="continue_link_qh445">Click Here to Continue to Contact</a>
            </div>
        </div>
    </section>

    <section id="contact" class="contact_section_qh334">
        <div class="container_qh778">
            <h2 class="section_title_qh223">Get In Touch</h2>
            <div class="contact_grid_qh556">
                <div class="contact_info_qh778">
                    <h3>Contact Information</h3>
                    <div class="contact_item_qh991">
                        <span>📍</span>
                        <span>2847 Riverside Drive, Suite 301<br>Portland, OR 97205</span>
                    </div>
                    <div class="contact_item_qh991">
                        <span>📞</span>
                        <a href="tel:+15034729856" class="phone_link_qh991">+1 (503) 472-9856</a>
                    </div>
                    <div class="contact_item_qh991">
                        <span>✉️</span>
                        <span>hello@quivarohub.com</span>
                    </div>
                    <div class="contact_item_qh991">
                        <span>🕒</span>
                        <span>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM<br>Sunday: By Appointment</span>
                    </div>
                    
                    <h3 style="margin-top: 2rem;">Why Choose QuivaroHub?</h3>
                    <ul style="margin-top: 1rem; padding-left: 1rem;">
                        <li>Personalized design solutions tailored to your lifestyle</li>
                        <li>Experienced team with diverse expertise</li>
                        <li>Commitment to sustainable and eco-friendly practices</li>
                        <li>Comprehensive project management from start to finish</li>
                        <li>Transparent pricing with no hidden fees</li>
                        <li>Ongoing support and maintenance guidance</li>
                    </ul>
                </div>
                
                <div class="contact_form_qh112">
                    <h3>Start Your Design Journey</h3>
                    <form>
                        <div class="form_group_qh334">
                            <label for="name_qh445">Full Name</label>
                            <input type="text" id="name_qh445" name="name" required>
                        </div>
                        <div class="form_group_qh334">
                            <label for="email_qh667">Email Address</label>
                            <input type="email" id="email_qh667" name="email" required>
                        </div>
                        <div class="form_group_qh334">
                            <label for="phone_qh889">Phone Number</label>
                            <input type="tel" id="phone_qh889" name="phone">
                        </div>
                        <div class="form_group_qh334">
                            <label for="project_qh112">Project Type</label>
                            <select id="project_qh112" name="project_type" style="width: 100%; padding: 0.8rem; border: none; border-radius: 5px; background: rgba(255,255,255,0.9); color: #333;">
                                <option value="">Select Project Type</option>
                                <option value="residential">Residential Design</option>
                                <option value="commercial">Commercial Space</option>
                                <option value="consultation">Design Consultation</option>
                                <option value="renovation">Renovation Project</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form_group_qh334">
                            <label for="message_qh334">Project Details</label>
                            <textarea id="message_qh334" name="message" rows="5" placeholder="Tell us about your project, timeline, and any specific requirements..."></textarea>
                        </div>
                        <button type="submit" class="cta_button_qh912" style="width: 100%;">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer_qh556">
        <div class="container_qh778">
            <div class="footer_content_qh778">
                <div class="footer_section_qh991">
                    <h4>QuivaroHub</h4>
                    <p>Transforming spaces, enhancing lives. We're passionate about creating beautiful, functional interiors that reflect your unique style and meet your everyday needs.</p>
                    <p style="margin-top: 1rem;">Follow us for design inspiration and project updates.</p>
                </div>
                
                <div class="footer_section_qh991">
                    <h4>Services</h4>
                    <a href="#services">Residential Design</a>
                    <a href="#services">Commercial Spaces</a>
                    <a href="#services">Color Consultation</a>
                    <a href="#services">Furniture Selection</a>
                    <a href="#services">Lighting Design</a>
                    <a href="#services">Space Planning</a>
                </div>
                
                <div class="footer_section_qh991">
                    <h4>Company</h4>
                    <a href="#about">About Us</a>
                    <a href="#team">Our Team</a>
                    <a href="#history">Company History</a>
                    <a href="#portfolio">Portfolio</a>
                    <a href="#awards">Awards</a>
                    <a href="#process">Design Process</a>
                </div>
                
                <div class="footer_section_qh991">
                    <h4>Contact</h4>
                    <p>2847 Riverside Drive, Suite 301<br>Portland, OR 97205</p>
                    <p><a href="tel:+15034729856" class="phone_link_qh991">+1 (503) 472-9856</a></p>
                    <p>hello@quivarohub.com</p>
                    <a href="#" onclick="openModal('privacy_qh778')">Privacy Policy</a>
                    <a href="#" onclick="openModal('terms_qh991')">Terms of Service</a>
                </div>
            </div>
            
            <div class="footer_bottom_qh112">
                <p>© 2024 QuivaroHub Interior Design. All rights reserved. | Licensed & Insured | Equal Opportunity Employer</p>
            </div>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy_qh778" class="modal_qh334">
        <div class="modal_content_qh556">
            <span class="close_qh778" onclick="closeModal('privacy_qh778')">×</span>
            <h2>Privacy Policy</h2>
            <p><strong>Last Updated: January 2024</strong></p>
            
            <h3>Information We Collect</h3>
            <p>QuivaroHub collects information you provide directly to us, such as when you create an account, request a consultation, or contact us. This may include your name, email address, phone number, and project details.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to provide, maintain, and improve our services, communicate with you about your projects, send you updates about our services, and comply with legal obligations.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy or as required by law.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
            
            <h3>Your Rights</h3>
            <p>You have the right to access, update, or delete your personal information. You may also opt out of certain communications from us.</p>
            
            <h3>Contact Us</h3>
            <p>If you have questions about this Privacy Policy, please contact us at hello@quivarohub.com or call <a href="tel:+15034729856">+1 (503) 472-9856</a>.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms_qh991" class="modal_qh334">
        <div class="modal_content_qh556">
            <span class="close_qh778" onclick="closeModal('terms_qh991')">×</span>
            <h2>Terms of Service</h2>
            <p><strong>Last Updated: January 2024</strong></p>
            
            <h3>Acceptance of Terms</h3>
            <p>By accessing and using QuivaroHub's services, you accept and agree to be bound by the terms and provision of this agreement.</p>
            
            <h3>Services Description</h3>
            <p>QuivaroHub provides interior design services including consultation, space planning, furniture selection, and project management. Specific services will be outlined in individual project agreements.</p>
            
            <h3>Client Responsibilities</h3>
            <p>Clients are responsible for providing accurate information, timely feedback, and payment according to agreed terms. Clients must also ensure access to project sites and obtain necessary permits.</p>
            
            <h3>Payment Terms</h3>
            <p>Payment schedules will be outlined in individual project contracts. Late payments may incur additional fees. All fees are non-refundable unless otherwise specified in writing.</p>
            
            <h3>Intellectual Property</h3>
            <p>All design concepts, plans, and materials created by QuivaroHub remain our intellectual property until full payment is received.</p>
            
            <h3>Limitation of Liability</h3>
            <p>QuivaroHub's liability is limited to the amount paid for services. We are not responsible for delays caused by factors beyond our control.</p>
            
            <h3>Governing Law</h3>
            <p>These terms are governed by the laws of Oregon. Any disputes will be resolved through arbitration in Portland, Oregon.</p>
            
            <p>For questions about these terms, contact us at hello@quivarohub.com or <a href="tel:+15034729856">+1 (503) 472-9856</a>.</p>
        </div>
    </div>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        window.onclick = function(event) {
            const modals = document.querySelectorAll('.modal_qh334');
            modals.forEach(modal => {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Form submission handler
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! We will contact you within 24 hours to discuss your project.');
        });

        // Add some interactive elements
        document.querySelectorAll('.service_card_qh889').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(-5px)';
            });
        });

        // Add scroll effect to navigation
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.nav_qh923_header');
            if (window.scrollY > 100) {
                nav.style.background = 'linear-gradient(135deg, rgba(44, 62, 80, 0.95), rgba(52, 73, 94, 0.95))';
                nav.style.backdropFilter = 'blur(10px)';
            } else {
                nav.style.background = 'linear-gradient(135deg, #2c3e50, #34495e)';
                nav.style.backdropFilter = 'none';
            }
        });
    </script>
</body>
</html>

