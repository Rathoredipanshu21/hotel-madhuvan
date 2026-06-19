<style>
    /* Scoped container for dual floating buttons */
    .hotel-cta-wrapper {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 9999;
        display: flex;
        flex-direction: column; /* Stacks buttons vertically */
        gap: 15px; /* Space between buttons */
        align-items: center;
    }

    /* Base styles for both floating buttons */
    .cta-floating-btn {
        width: 60px;
        height: 60px;
        color: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        text-decoration: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        position: relative;
        transition: all 0.4s ease;
    }

    /* Call Button Specifics (Hotel Theme Red) */
    .btn-call {
        background-color: #EC3237; 
    }
    .btn-call:hover {
        transform: scale(1.1) translateY(-5px);
        background-color: #ffffff;
        color: #EC3237;
    }

    /* WhatsApp Button Specifics (Official Green) */
    .btn-whatsapp {
        background-color: #25d366; 
    }
    .btn-whatsapp:hover {
        transform: scale(1.1) translateY(-5px);
        background-color: #ffffff;
        color: #25d366;
    }

    /* Continuous Glowing Border Effect */
    .cta-floating-btn::before {
        content: '';
        position: absolute;
        inset: -5px;
        border: 2px solid transparent;
        border-radius: 50%;
        animation: hotel-pulse-glow 2s infinite;
        opacity: 0;
    }

    /* Assigning glow colors based on button type */
    .btn-call::before {
        border-color: #EC3237; /* Red glow for call */
    }
    
    .btn-whatsapp::before {
        border-color: #25d366; /* Green glow for WhatsApp */
        animation-delay: 1s; /* Offset animation so they don't pulse exactly together */
    }

    /* Smooth Bouncing Icon Animation */
    .cta-floating-btn i {
        animation: cta-icon-bounce 3s infinite;
    }

    @keyframes hotel-pulse-glow {
        0% {
            transform: scale(0.9);
            opacity: 1;
            border-width: 2px;
        }
        70% {
            transform: scale(1.2);
            opacity: 0.3;
            border-width: 1px;
        }
        100% {
            transform: scale(1.3);
            opacity: 0;
            border-width: 0px;
        }
    }

    @keyframes cta-icon-bounce {
        0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
        40% {transform: translateY(-5px);}
        60% {transform: translateY(-3px);}
    }

    /* Responsive adjustment for small phone screens */
    @media (max-width: 768px) {
        .hotel-cta-wrapper {
            bottom: 20px;
            right: 20px;
            gap: 12px;
        }
        .cta-floating-btn {
            width: 50px;
            height: 50px;
            font-size: 24px;
        }
    }
</style>

<div class="hotel-cta-wrapper">
    <a href="tel:+918873009933" 
       class="cta-floating-btn btn-call" 
       title="Call Hotel Madhuvan Now">
        <i class="fa-solid fa-phone"></i>
    </a>

    <a href="https://wa.me/918873009933?text=Hello%20Hotel%20Madhuvan,%20I%20would%20like%20to%20make%20a%20booking%20inquiry." 
       class="cta-floating-btn btn-whatsapp" 
       target="_blank" 
       title="Chat with us on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
</div>