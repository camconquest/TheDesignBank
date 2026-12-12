# GitHub Setup

---

Using terminal/console, navigate to the folder you want to have Wordpress in and git clone this repository

**SSH** `git clone git@github.com:designbankdb/TheDesignBank.git .`

**HTTPS** `git clone https://github.com/designbankdb/TheDesignBank.git . `

---

# The Challenge

In the project folder there is a Figma file to take styling from, the font is included, but it is your decision how you import this.

**All images and font file can be found in /assets folder**

1. Setup a local WordPress developer environment using provided docker compose.yml or any other preferred method.
2. Create a WordPress homepage for the Figma design using PHP, HTML and CSS, that works on both desktop and mobile.
3. Use **Advanced Custom Fields(ACF)** plugin to make "About The Print Bank" section heading and text editable from the WordPress admin panel.
4. Try match the Figma design as closely as you can, and make sure the layout is responsive across desktop (1920px) and mobile (402px).

On completion, submit the GitHub or Bitbucket, with **code and database sql file**, to web@thedesignbank.co.uk.

Use Git as you would normally, committing when you would normally, branching if necessary.

If there are any questions, please reach out to web@thedesignbank.co.uk

---

# Wordpress Docker Install

**!! Important make sure that docker deamon is installed and working !!**

Change the 'Volumes' in the 'compose.yml' to link your local folders with those on the docker image. Run `docker-compose up -d` this will build the containers, and install WordPress in your local folder.

Once this has completed you should be able to setup the WordPress site on http://localhost:8080/

---

# Folder Structure

/exercise-theme is the main theme we are creating, it includes all php files and a /styles folder containing one minified css file. The main styles folder is kept outside of /exercise-theme so wordpress only gets the minified file.

CSS is minified using Vite, to create the minified file, run docker as normal, and open any of the existing CSS files and save it. This should create the minified file for you.
