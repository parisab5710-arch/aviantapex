<!DOCTYPE html>
<html lang="en-US">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pioneering Avian Conservation with Aviant Apex</title>
  <link rel="icon" href="favicon.ico">
  <link href="https://fonts.bunny.net/css?family=Raleway:300,700" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root {
      --primary-light: oklch(0.69 0.13 85);
      --primary: oklch(0.49 0.13 85);
      --primary-dark: oklch(0.34 0.13 85);
      --accent: oklch(0.55 0.15 45);
      --surface: oklch(0.99 0.01 85);
      --text-dark: oklch(0.20 0.05 85);
      --text-light: oklch(0.98 0.01 85);
    }
    
    body {
      font-family: 'Raleway', sans-serif;
      font-weight: 300;
      color: var(--text-dark);
      background-color: var(--surface);
    }
    
    h1, h2, h3, h4, h5, h6 {
      font-weight: 700;
      color: var(--primary-dark);
    }

    .btn-accent {
      background-color: var(--accent);
      color: var(--text-light);
      padding: 0.75rem 1.5rem;
      border-radius: 12px;
      font-weight: 700;
      text-decoration: none;
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }
    .btn-accent:hover {
      background-color: oklch(0.65 0.15 45); /* Slightly lighter accent on hover */
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .card-thin-border {
      border: 1px solid var(--primary-light);
      border-radius: 12px;
      padding: 1.5rem;
      background-color: var(--surface);
      transition: box-shadow 0.3s ease;
    }
    .card-thin-border:hover {
      box-shadow: 0 6px 16px rgba(0,0,0,0.1); /* shadow-grow effect */
    }

    .section-padding {
      padding-top: 1.5rem;
      padding-bottom: 1.5rem;
    }

    .shadow-grow-hover:hover {
      box-shadow: 0 8px 24px rgba(0,0,0,0.15); /* More pronounced shadow for general elements */
    }

    .image-zoom-hover {
        overflow: hidden;
    }
    .image-zoom-hover img {
        transition: transform 0.5s ease-in-out;
    }
    .image-zoom-hover:hover img {
        transform: scale(1.05);
    }

    input[type="text"],
    input[type="email"],
    textarea,
    select {
      border: 1px solid var(--primary-light);
      border-radius: 12px;
      padding: 0.75rem 1rem;
      background-color: var(--surface);
      color: var(--text-dark);
      width: 100%;
    }
    input::placeholder, textarea::placeholder {
      color: oklch(0.40 0.05 85);
    }

    /* For accessibility: ensure text contrast over colored backgrounds */
    .hero-section {
      background-color: var(--primary);
    }
    .hero-section h1, .hero-section p {
      color: var(--text-light);
    }
    .footer-section {
        background-color: var(--primary-dark);
        color: var(--text-light);
    }
    .footer-section h2, .footer-section h3 {
        color: var(--text-light);
    }
    .footer-section a {
        color: var(--accent);
    }
    .footer-section a:hover {
        color: oklch(0.65 0.15 45);
    }


    /* Cookie Banner Styling */
    #cookie-consent-banner {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background-color: var(--text-dark);
      color: var(--text-light);
      padding: 1rem 1.5rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
      z-index: 1000;
      font-size: 0.9rem;
      box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
    }
    #cookie-consent-banner p {
      margin: 0;
      color: var(--text-light);
    }
    #cookie-consent-banner button {
      background-color: var(--accent);
      color: var(--text-light);
      padding: 0.5rem 1.25rem;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: background-color 0.2s ease;
    }
    #cookie-consent-banner button:hover {
      background-color: oklch(0.65 0.15 45);
    }
    @media (min-width: 768px) {
      #cookie-consent-banner {
        flex-direction: row;
      }
    }
  </style>
</head>
<body class="antialiased">
  <header class="bg-surface shadow-md fixed top-0 left-0 w-full z-50 py-3 section-padding">
    <nav class="container mx-auto flex flex-col md:flex-row items-center justify-between px-4">
      <div class="flex items-center justify-center md:justify-start w-full md:w-auto mb-4 md:mb-0">
        <a href="#" class="text-2xl font-bold text-primary-dark">Aviant Apex</a>
      </div>
      <div class="flex flex-col md:flex-row items-center justify-between w-full md:w-auto gap-4">
        <ul class="flex flex-col md:flex-row gap-4 md:gap-6 text-primary-dark font-semibold text-lg">
          <li><a href="#about" class="hover:text-accent transition-colors duration-300">About Us</a></li>
          <li><a href="#services" class="hover:text-accent transition-colors duration-300">Services</a></li>
        </ul>
        <ul class="flex flex-col md:flex-row gap-4 md:gap-6 text-primary-dark font-semibold text-lg">
          <li><a href="#methodologies" class="hover:text-accent transition-colors duration-300">Methodologies</a></li>
          <li><a href="#contact" class="btn-accent">Contact</a></li>
        </ul>
      </div>
    </nav>
  </header>
<main>
    <section id="home" class="hero-section section-padding pt-[100px] md:pt-[120px]">
      <div class="container mx-auto flex flex-col md:flex-row items-center justify-between gap-8 px-4">
        <div class="md:w-3/5 text-center md:text-left">
          <h1 class="text-4xl md:text-5xl lg:text-6xl mb-4 leading-tight font-bold">Pioneering Avian Conservation with Aviant Apex</h1>
          <p class="text-lg md:text-xl mb-8 font-light">Expert environmental consulting for bird habitat restoration and ecological landscaping.</p>
          <a href="#contact" class="btn-accent shadow-grow-hover">Discuss Your Project</a>
        </div>
        <div class="md:w-2/5 flex justify-center md:justify-end image-zoom-hover rounded-xl overflow-hidden aspect-w-3 aspect-h-2 w-full md:w-auto">
          <img src="images/hero-avian-flight-consultation-768x512.jpeg" alt="A diverse flock of birds in restored natural habitat" width="768" height="512" class="max-w-full h-auto rounded-xl">
        </div>
      </div>
    </section>

    <section id="about" class="section-padding">
      <div class="container mx-auto max-w-3xl text-center px-4">
        <h2 class="text-3xl md:text-4xl mb-6">Dedicated to Ecological Harmony</h2>
        <p class="text-lg mb-8 font-light">At Aviant Apex, we specialize in bridging the gap between human development and avian ecology. Based in New York, our expert ornithologists and ecological landscapers work relentlessly to ensure migratory paths remain unhindered and natural habitats thrive amidst changing environments. Our passion lies in creating a future where both nature and progress can coexist sustainably.</p>
        <div class="image-zoom-hover rounded-xl overflow-hidden aspect-w-3 aspect-h-2 w-full mx-auto max-w-lg md:max-w-full">
          <img src="images/about-our-mission-768x512.jpeg" alt="Ecologists surveying a wetland area" width="768" height="512" class="rounded-xl max-w-full h-auto">
        </div>
      </div>
    </section>

    <section id="services" class="section-padding bg-surface">
      <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl text-center mb-10">Our Consulting Services</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div class="card-thin-border shadow-grow-hover flex flex-col gap-4">
            <div class="rounded-lg overflow-hidden image-zoom-hover aspect-w-4 aspect-h-2">
              <img src="images/service-habitat-restoration-512x256.jpeg" alt="Restored coastal bird habitat" width="512" height="256" class="w-full h-full object-cover rounded-lg">
            </div>
            <h3 class="text-xl font-bold">Bird Habitat Restoration</h3>
            <p class="font-light">Comprehensive revitalization of degraded ecosystems to support native and migratory avian species. We design and implement plans that bring vitality back to crucial habitats, ensuring a flourishing environment for birds.</p>
          </div>
          <div class="card-thin-border shadow-grow-hover flex flex-col gap-4">
            <div class="rounded-lg overflow-hidden image-zoom-hover aspect-w-4 aspect-h-2">
              <img src="images/service-ornithological-survey-512x256.jpeg" alt="Ornithologist utilizing surveying equipment" width="512" height="256" class="w-full h-full object-cover rounded-lg">
            </div>
            <h3 class="text-xl font-bold">Ornithological Surveys</h3>
            <p class="font-light">Detailed population monitoring, species identification, and behavioral studies for compliance and conservation. Our expert team uses cutting-edge methods to gather essential data for informed decision-making.</p>
          </div>
          <div class="card-thin-border shadow-grow-hover flex flex-col gap-4">
            <div class="rounded-lg overflow-hidden image-zoom-hover aspect-w-4 aspect-h-2">
              <img src="images/service-migratory-analysis-512x256.jpeg" alt="Digital maps of bird flyways overlaid on geography" width="512" height="256" class="w-full h-full object-cover rounded-lg">
            </div>
            <h3 class="text-xl font-bold">Migratory Path Analysis</h3>
            <p class="font-light">Mapping and analyzing flyways utilizing advanced radar and telemetry to prevent infrastructure impact. We help developers and planners avoid critical conflicts with vital avian migration routes.</p>
          </div>
          <div class="card-thin-border shadow-grow-hover flex flex-col gap-4">
            <div class="rounded-lg overflow-hidden image-zoom-hover aspect-w-4 aspect-h-2">
              <img src="images/service-impact-assessment-512x256.jpeg" alt="Wind turbine impact study area" width="512" height="256" class="w-full h-full object-cover rounded-lg">
            </div>
            <h3 class="text-xl font-bold">Avian Impact Assessments</h3>
            <p class="font-light">Pre-construction risk evaluations for wind farms, urban developments, and transmission lines. Our assessments provide crucial insights, guiding projects towards environmentally responsible outcomes.</p>
          </div>
          <div class="card-thin-border shadow-grow-hover flex flex-col gap-4">
            <div class="rounded-lg overflow-hidden image-zoom-hover aspect-w-4 aspect-h-2">
              <img src="images/service-ecological-landscaping-512x256.jpeg" alt="Urban corporate park planted with native shrubs and trees" width="512" height="256" class="w-full h-full object-cover rounded-lg">
            </div>
            <h3 class="text-xl font-bold">Ecological Landscaping</h3>
            <p class="font-light">Designing corporate and public spaces with native flora to attract and sustain local bird populations. We create vibrant, bird-friendly landscapes that enhance biodiversity and aesthetic appeal.</p>
          </div>
        </div>
      </div>
    </section>

    <section id="methodologies" class="section-padding">
      <div class="container mx-auto max-w-3xl text-center px-4">
        <h2 class="text-3xl md:text-4xl mb-6">Scientific Precision & Sustainable Practices</h2>
        <p class="text-lg mb-8 font-light">Aviant Apex employs an integrated data approach. By combining real-time telemetry with historical nesting data, we accurately predict spatial usage. This ensures environmentally sound decision-making that avoids structural liabilities and promotes ecological net gain. Our rigorous scientific methods ensure that every recommendation is backed by robust data and a deep understanding of avian biology.</p>
        <div class="flex flex-wrap justify-center gap-6 mt-8">
          <div class="text-primary-dark text-xl md:text-2xl font-bold p-4 rounded-lg bg-primary-light bg-opacity-20">1M+ Acres Assessed</div>
          <div class="text-primary-dark text-xl md:text-2xl font-bold p-4 rounded-lg bg-primary-light bg-opacity-20">50+ Species Protected</div>
          <div class="text-primary-dark text-xl md:text-2xl font-bold p-4 rounded-lg bg-primary-light bg-opacity-20">100% Regulatory Compliance</div>
        </div>
      </div>
    </section>

    <section id="impact" class="section-padding bg-surface">
      <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl text-center mb-10">Conservation Outcomes</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div class="card-thin-border shadow-grow-hover flex flex-col md:flex-row items-center gap-6">
            <div class="flex-shrink-0">
              <img src="images/testimonial-elena-rostova-128x128.jpeg" alt="Dr. Elena Rostova" class="w-32 h-32 rounded-full object-cover">
            </div>
            <div class="text-center md:text-left">
              <p class="italic mb-4 font-light leading-relaxed">"The migratory path analysis provided by Aviant Apex saved our development from critical regulatory delays and protected a major waterfowl route. Their foresight and expertise were invaluable."</p>
              <p class="font-bold text-primary-dark">Dr. Elena Rostova</p>
              <p class="text-sm text-gray-600">Director of Environmental Planning</p>
            </div>
          </div>
          <div class="card-thin-border shadow-grow-hover flex flex-col md:flex-row items-center gap-6">
            <div class="flex-shrink-0">
              <img src="images/testimonial-marcus-thorne-128x128.jpeg" alt="Marcus Thorne" class="w-32 h-32 rounded-full object-cover">
            </div>
            <div class="text-center md:text-left">
              <p class="italic mb-4 font-light leading-relaxed">"Their deep understanding of ecological landscaping transformed our campus into a thriving sanctuary for local songbirds. We've seen a noticeable increase in biodiversity and employee satisfaction."</p>
              <p class="font-bold text-primary-dark">Marcus Thorne</p>
              <p class="text-sm text-gray-600">Facilities Lead, EcoTech Corp</p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<footer id="contact" class="footer-section section-padding">
    <div class="container mx-auto px-4 py-8">
      <h2 class="text-3xl md:text-4xl text-center mb-8">Partner with Aviant Apex</h2>
      <p class="text-lg text-center mb-10 font-light max-w-2xl mx-auto">Connect with our New York office to discuss your environmental consulting needs. We are eager to bring our expertise to your next project, ensuring sustainable and ecologically sound outcomes.</p>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-16">
        <div class="flex flex-col gap-4 text-center md:text-left">
          <h3 class="text-xl font-bold mb-2">Our Office</h3>
          <p class="font-light">48-25 43rd Street, New York, New York, 11377, USA</p>
          <p class="font-light">Phone: +13052088486</p>
          <p class="font-light">Email: <a href="mailto:info@aviantapex.com" class="hover:underline">info@aviantapex.com</a></p>
          <div class="rounded-xl overflow-hidden mt-4 shadow-grow-hover">
            <iframe
              width="100%"
              height="250"
              frameborder="0"
              style="border:0"
              src="https://www.google.com/maps/embed/v1/place?q=New%20York,USA&zoom=10&key=YOUR_GOOGLE_MAPS_API_KEY"
              allowfullscreen>
            </iframe>
          </div>
        </div>

        <div>
          <h3 class="text-xl font-bold mb-4 text-center md:text-left">Request a Consultation</h3>
          <form class="flex flex-col gap-4">
            <input type="text" placeholder="Name" required class="font-light">
            <input type="email" placeholder="Email Address" required class="font-light">
            <select class="font-light">
              <option value="">Select Service of Interest</option>
              <option value="Habitat Restoration">Habitat Restoration</option>
              <option value="Surveying">Surveying</option>
              <option value="Impact Assessment">Impact Assessment</option>
              <option value="Other">Other</option>
            </select>
            <textarea placeholder="Project Details" rows="4" class="font-light"></textarea>
            <button type="submit" class="btn-accent shadow-grow-hover w-full md:w-auto self-center md:self-start">Request Consultation</button>
          </form>
        </div>
      </div>

      <div class="text-center mt-12 pt-6 border-t border-primary-light border-opacity-30">
        <p class="text-sm font-light">&copy; 2024 Aviant Apex. All rights reserved.</p>
        <p class="text-sm mt-2">
            <a href="./privacy.html" class="text-text-light hover:underline px-2">Privacy Policy</a> | 
            <a href="./tos.html" class="text-text-light hover:underline px-2">Terms of Service</a>
        </p>
      </div>
    </div>
  </footer>

  <div id="cookie-consent-banner" class="hidden">
    <p>We use cookies to enhance your experience. By continuing to visit this site you agree to our use of cookies.</p>
    <button id="accept-cookies">Accept</button>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const cookiePrefix = 'consent_'; 
      const cookieName = `${cookiePrefix}${Math.random().toString(36).substring(7)}`; 
      const cookieBanner = document.getElementById('cookie-consent-banner');
      const acceptButton = document.getElementById('accept-cookies');

      function getCookie(name) {
        const nameEQ = name + "=";
        const ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
          let c = ca[i];
          while (c.charAt(0) === ' ') c = c.substring(1, c.length);
          if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
      }

      function setCookie(name, value, days) {
        let expires = "";
        if (days) {
          const date = new Date();
          date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
          expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/";
      }

      const userConsent = getCookie(cookieName);

      if (!userConsent) {
        cookieBanner.classList.remove('hidden');
      }

      acceptButton.addEventListener('click', () => {
        setCookie(cookieName, 'true', 365); // Consent for 1 year
        cookieBanner.classList.add('hidden');
      });
    });
  </script>
</body>
</html>