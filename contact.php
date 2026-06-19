<?php
// Include Database
require_once 'config/db.php';

$success_message = false;

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $query = "INSERT INTO hotel_contacts (name, phone, email, subject, message) 
              VALUES ('$name', '$phone', '$email', '$subject', '$message')";
    
    if (mysqli_query($conn, $query)) {
        $success_message = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Hotel Madhuvan</title>
    <link rel="icon" href="Assets/icon.png" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'hotel-red': '#EC3237',
                        'hotel-dark-red': '#D32B31',
                        'hotel-dark': '#0F172A',
                    },
                    fontFamily: {
                        sans: ['Montserrat', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background: linear-gradient(135deg, #F8FAFC 0%, #FFF5F5 50%, #F1F5F9 100%);
            margin: 0; padding: 0; overflow-x: clip !important; -webkit-tap-highlight-color: transparent;
        }
        * { font-style: normal !important; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #EC3237; border-radius: 4px; }
        .bg-pattern-subtle {
            background-image: radial-gradient(rgba(236, 50, 55, 0.04) 2px, transparent 2px);
            background-size: 30px 30px;
        }
    </style>
</head>
<body class="font-sans text-slate-800 antialiased flex flex-col min-h-screen bg-pattern-subtle">

    <?php include 'navbar.php'; ?>
    <?php include 'CTA.php'; ?>
    <?php if($success_message): ?>
    <div id="successOverlay" class="fixed inset-0 z-[100] bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-300">
        <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-md w-full text-center transform scale-100 transition-transform duration-300 relative overflow-hidden" data-aos="zoom-in">
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-500 opacity-10 rounded-full blur-2xl"></div>
            <div class="w-20 h-20 mx-auto bg-emerald-50 rounded-full flex items-center justify-center text-emerald-500 text-3xl mb-5 shadow-inner">
                <i class="fa-solid fa-check"></i>
            </div>
            <h2 class="font-serif text-2xl font-bold text-slate-900 mb-2">Message Sent!</h2>
            <p class="text-slate-500 text-sm font-medium mb-6">Thank you for contacting Hotel Madhuvan. Our team will get back to you shortly.</p>
            <button onclick="document.getElementById('successOverlay').style.display='none'" class="w-full bg-slate-900 text-white font-bold py-3 rounded-xl hover:bg-[#EC3237] transition-colors">
                Close window
            </button>
        </div>
    </div>
    <?php endif; ?>

    <section class="relative w-full h-[55vh] min-h-[450px] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 w-full h-full z-0">
            <img src="Assets/contact.avif" alt="Contact Hotel" class="w-full h-full object-cover transform scale-100 transition-transform duration-[20s] ease-out hover:scale-110">
        </div>
        <div class="absolute inset-0 bg-gradient-to-b from-[#0F172A]/90 via-[#0F172A]/60 to-[#0F172A]/95 z-10"></div>
        <div class="relative z-20 text-center max-w-4xl w-[90%] px-4 mt-16" data-aos="zoom-in" data-aos-duration="1000">
            <div class="flex items-center justify-center gap-3 text-white/80 text-[10px] md:text-xs font-bold mb-5 tracking-[0.2em] uppercase">
                <a href="index.php" class="hover:text-hotel-red transition-colors">Home</a>
                <span class="w-1 h-1 rounded-full bg-hotel-red"></span>
                <span class="text-hotel-red">Contact Us</span>
            </div>
            <h1 class="font-serif text-4xl sm:text-5xl md:text-6xl font-extrabold text-white leading-tight mb-5 drop-shadow-2xl">
                Get In <span class="text-hotel-red">Touch</span>
            </h1>
            <p class="text-white/90 text-[14px] md:text-base font-medium max-w-2xl mx-auto leading-relaxed drop-shadow">
                Whether you're planning your next stay, organizing a grand event, or simply have a question, our dedicated team is here to assist you 24/7.
            </p>
        </div>
    </section>

    <section class="relative w-full py-16 lg:py-24 overflow-hidden z-20 -mt-10">
        <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
                
                <div class="lg:col-span-5 space-y-6" data-aos="fade-right">
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="w-10 h-1 bg-hotel-red rounded-full"></span>
                            <h4 class="text-hotel-red font-sans font-bold tracking-widest uppercase text-xs">Reach Out To Us</h4>
                        </div>
                        <h2 class="font-serif text-3xl md:text-4xl font-extrabold text-slate-900 mb-4">We're Here to Help</h2>
                        <p class="text-slate-500 font-medium text-sm md:text-base leading-relaxed">
                            Experience flawless hospitality from your very first interaction. Do not hesitate to contact us regarding room reservations, banquet bookings, or special dining requests.
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100 flex items-start gap-5 hover:-translate-y-1 transition-transform duration-300">
                        <div class="w-14 h-14 rounded-full bg-red-50 flex items-center justify-center text-hotel-red text-2xl shrink-0"><i class="fa-solid fa-map-location-dot"></i></div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-2">Our Location</h4>
                            <p class="font-bold text-slate-800 text-[15px] leading-relaxed">Grand Trunk Rd, Gobindpur,<br> Dhanbad, Jharkhand 828109</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100 flex items-start gap-5 hover:-translate-y-1 transition-transform duration-300">
                        <div class="w-14 h-14 rounded-full bg-red-50 flex items-center justify-center text-hotel-red text-2xl shrink-0"><i class="fa-solid fa-phone-volume"></i></div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-2">Direct Contact</h4>
                            <a href="tel:+918873009933" class="font-extrabold text-slate-800 hover:text-hotel-red transition-colors text-xl">+91 88730 09933</a>
                            <p class="text-xs text-slate-500 font-medium mt-1">Available 24/7 for your assistance</p>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-100 flex items-start gap-5 hover:-translate-y-1 transition-transform duration-300">
                        <div class="w-14 h-14 rounded-full bg-red-50 flex items-center justify-center text-hotel-red text-2xl shrink-0"><i class="fa-solid fa-envelope-open-text"></i></div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-2">Email Address</h4>
                            <a href="mailto:hotelmadhuvan678@gmail.com" class="font-bold text-slate-800 hover:text-hotel-red transition-colors text-[15px]">hotelmadhuvan678@gmail.com</a>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 mt-8 lg:mt-0" data-aos="fade-left" data-aos-delay="200">
                    <div class="bg-white p-8 md:p-12 rounded-[2.5rem] shadow-2xl shadow-slate-200/60 border border-slate-100 relative overflow-hidden">
                        <div class="absolute -top-20 -right-20 w-48 h-48 bg-hotel-red opacity-10 rounded-full blur-[60px] pointer-events-none"></div>

                        <h3 class="font-serif text-2xl md:text-3xl font-extrabold text-slate-900 mb-2 relative z-10">Send a Message</h3>
                        <p class="text-slate-500 text-[13px] md:text-sm font-medium mb-8 relative z-10">Fill out the form below and our team will get back to you immediately.</p>

                        <form action="" method="POST" class="space-y-6 relative z-10">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Full Name</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400"><i class="fa-regular fa-user"></i></div>
                                        <input type="text" name="name" required class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm font-medium focus:ring-2 focus:ring-hotel-red focus:bg-white outline-none transition-all" placeholder="Enter your name">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Phone Number</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400"><i class="fa-solid fa-phone"></i></div>
                                        <input type="tel" name="phone" required class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm font-medium focus:ring-2 focus:ring-hotel-red focus:bg-white outline-none transition-all" placeholder="Your phone number">
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Email Address</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400"><i class="fa-regular fa-envelope"></i></div>
                                        <input type="email" name="email" required class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm font-medium focus:ring-2 focus:ring-hotel-red focus:bg-white outline-none transition-all" placeholder="Your email address">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Subject</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400"><i class="fa-solid fa-bars-staggered"></i></div>
                                        <select name="subject" required class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm font-medium focus:ring-2 focus:ring-hotel-red focus:bg-white outline-none appearance-none transition-all cursor-pointer">
                                            <option value="General Inquiry">General Inquiry</option>
                                            <option value="Room Booking">Room Booking</option>
                                            <option value="Banquet/Event">Banquet / Event Booking</option>
                                            <option value="Feedback">Feedback</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">Your Message</label>
                                <textarea name="message" rows="5" required class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm font-medium focus:ring-2 focus:ring-hotel-red focus:bg-white outline-none transition-all resize-none" placeholder="How can we help you today?"></textarea>
                            </div>

                            <button type="submit" name="submit_contact" class="w-full md:w-auto bg-hotel-red hover:bg-hotel-dark-red text-white px-10 py-4 rounded-xl font-extrabold shadow-lg shadow-red-500/30 transition-all transform hover:-translate-y-1 flex items-center justify-center gap-2">
                                Send Message <i class="fa-regular fa-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="w-full relative bg-slate-900 border-t-8 border-hotel-red" data-aos="fade-up">
        <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white px-8 py-3 rounded-full shadow-xl border border-slate-100 flex items-center gap-3 z-20">
            <span class="relative flex h-3 w-3">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-hotel-red opacity-75"></span>
              <span class="relative inline-flex rounded-full h-3 w-3 bg-hotel-red"></span>
            </span>
            <span class="font-bold text-slate-800 text-xs md:text-sm uppercase tracking-widest">Navigate To Us</span>
        </div>
        <div class="w-full h-[400px] sm:h-[500px] lg:h-[600px] relative z-10 filter grayscale-[20%] hover:grayscale-0 transition-all duration-700">
            <iframe src="https://maps.google.com/maps?q=Hotel%20Madhuvan,%20Grand%20Trunk%20Rd,%20Gobindpur,%20Dhanbad%20,%20Jharkhand%20828109&t=&z=15&ie=UTF8&iwloc=&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({ once: true, offset: 50, duration: 800 });
        });
    </script>
</body>
</html>