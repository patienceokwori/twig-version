🎟️ Ticket App — Twig Version

A simple ticket management web app built using PHP and Twig templating engine, styled with Tailwind CSS.

***** Features
Clean and modern interface using TailwindCSS

Login and Signup pages

Dashboard and Landing page

Twig templating for maintainable front-end structure

Local hosting with XAMPP

Used Ngrok to make it public


🧩 Project Structure
twig-version/
│
├── public/
│   └── index.php           # Entry point (router)
│
├── templates/              # Twig templates
│   ├── base.twig
│   ├── login.twig
│   ├── signup.twig
│   ├── dashboard.twig
│   └── landing.twig
│
├── vendor/                 # Composer dependencies
├── composer.json
└── composer.lock

⚙️ Local Setup
Step 1 — Requirements

PHP 8+

XAMPP
 installed

Composer
 installed

Step 2 — Clone the Repo
git clone https://github.com/patienceokwori/twig-version.git
cd twig-version

Step 3 — Install Dependencies
composer install

Step 4 — Start Local Server

Move the project folder into your XAMPP htdocs directory:

C:\xampp\htdocs\twig-version


Then start Apache from XAMPP Control Panel.

Visit the app:

http://localhost/twig-version/public/

🌍 Host Locally (Public URL) using Ngrok
Step 1 — Install Ngrok

Download from https://ngrok.com/download

Step 2 — Connect Your Account

After installing:

ngrok config add-authtoken <YOUR_AUTH_TOKEN>

Step 3 — Start Tunneling
ngrok http 80


✅ Ngrok will give you a public link, e.g.

https://your-app-name.ngrok-free.dev


That link is temporary live app!

💡 You must keep ngrok running for the link to stay active.


TailwindCSS is loaded via CDN in base.twig

If Tailwind styles don’t appear, make sure the HTML references:

<script src="https://cdn.tailwindcss.com"></script>


Restart ngrok each time you restart XAMPP.

🧑‍💻 Author

Patience Okwori
GitHub Profile
