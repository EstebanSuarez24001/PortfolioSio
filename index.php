<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Portfolio - Esteban Suarez</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <header>
        
        <nav class="navbar">
            <ul>
                <li><a href="#">Accueil</a></li>
                <li><a href="#Réalisation">Réalisation</a></li>
                <li><a href="#contact">Contactez moi</a></li>
                <li><a href="#compétences">Compétences</a></li>
                <li><a href="https://www.linkedin.com/in/esteban-suarez-btssio/" target="_blank" class="linkedin">LinkedIn</a></li>
            </ul>
        </nav>
        
    </header>

    <main>
        
        <section class="intro">
            <h1>SUAREZ Esteban</h1>
            <p>
            Actuellement étudiant en <strong>BTS SIO option SISR</strong>, je me passionne pour 
            l’administration système, la virtualisation et la cybersécurité. 
            J’aime comprendre ce qui se passe “derrière la machine”, optimiser un réseau,
            sécuriser une infrastructure ou déployer des environnements techniques.
        </p>

        <p>
            Après le BTS, je souhaite poursuivre mes études vers une 
            <strong>licence professionnelle, un master ou une école d’ingénieur</strong> 
            afin de me spécialiser davantage dans les métiers liés aux systèmes, réseaux et à la sécurité informatique.
        </p>
    </div>

    <h2 class="titre-metiers">Métiers que je vise</h2>

    <div class="metiers-cards">
        <div class="metier-card">
            <h3>Administrateur Systèmes & Réseaux</h3>
            <p>Gestion des serveurs, supervision du réseau et optimisation des infrastructures.</p>
        </div>

        <div class="metier-card">
            <h3>Analyste Cybersécurité</h3>
            <p>Détection, prévention et gestion des incidents de sécurité.</p>
        </div>

        <div class="metier-card">
            <h3>Ingénieur Cloud</h3>
            <p>Déploiement d’architectures cloud, conteneurisation et environnements distribués.</p>
        </div>
    </div>

</section>

        <h2>Mon Parcours</h2>
        <section class="parcours">
            <div class="etape">
                <h3>📘 Seconde Générale</h3>
                <p>Lycée Montchapet</p>
                <span class="date">2022-2023</span>
            </div>
            <div class="etape">
                <h3>📘 Bac technologique STMG</h3>
                <p>Lycée Montchapet - Mention Bien</p>
                <span class="date">2023-2025</span>
            </div>
            <div class="etape">
                <h3>📘 BTS SIO</h3>
                <p>Lycée Saint-Benigne</p>
                <span class="date">2025-2027</span>
            </div>
        </section>

        <h2 class="titre-logiciels">Les Logiciels que j'utilise</h2>
        <section class="logiciels">
            <div class="logiciel">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/9a/Visual_Studio_Code_1.35_icon.svg/1200px-Visual_Studio_Code_1.35_icon.svg.png" alt="Visual Studio Code">
                <h3>Visual Studio Code</h3>
                <p>
                    Un éditeur de code rapide et puissant doté de nombreuses extensions pour faciliter le développement dans tous les langages.
                </p>
            </div>

            <div class="logiciel">
                <img src="https://logos-world.net/wp-content/uploads/2024/10/Azure-DevOps-Logo.png" alt="Azure DevOps">
                <h3>Azure DevOps</h3>
                <p>
                    Une plateforme de Microsoft permettant la gestion de projet, le versionnement et l’intégration/déploiement continu.
                </p>
            </div>

            <div class="logiciel">
                <img src="https://static.vecteezy.com/system/resources/previews/027/127/463/non_2x/javascript-logo-javascript-icon-transparent-free-png.png" alt="JavaScript">
                <h3>JavaScript</h3>
                <p>
                    Un langage essentiel du développement web permettant de rendre les pages interactives et dynamiques.
                </p>
            </div>

            <div class="logiciel">
                <img src="https://images.icon-icons.com/2108/PNG/512/docker_icon_130955.png" alt="Docker">
                <h3>Docker</h3>
                <p>
                    Docker est une plateforme qui permet de créer, déployer et exécuter des applications dans des conteneurs. Ces conteneurs isolent l’application et ses dépendances pour un fonctionnement identique sur n’importe quel environnement.
                </p>
            </div>

            <div class="logiciel">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/ff/VirtualBox_2024_Logo.svg/1200px-VirtualBox_2024_Logo.svg.png" alt="VirtualBox">
                <h3>VirtualBox</h3>
                <p>
                    VirtualBox est un logiciel de virtualisation qui permet d’exécuter plusieurs systèmes d’exploitation sur une seule machine physique. Idéal pour tester différents OS ou configurer des environnements sans toucher à son ordinateur principal.
                </p>
            </div>
        </section>

        <h2 id="Réalisation">Réalisation</h2>
        <section class="realisations">
            <div class="projet">
                <img src="https://img.freepik.com/photos-gratuite/concept-hebergement-site-web-lumiere-vive_23-2149406783.jpg?semt=ais_hybrid&w=740&q=80" alt="Capture d'écran du portfolio">
                <div class="projet-info">
                    <h3>Développement et déploiement de mon portfolio</h3>
                    <p>
                        J'ai conçu et développé ce portfolio en HTML, CSS et un peu de JavaScript pour présenter mes compétences, mon parcours et mes projets. Il est entièrement responsive et déployé en ligne pour être accessible partout.
                    </p>
                    <a href="#" class="btn">Voir le projet</a>
                </div>
            </div>
            <div class="projet">
    <img src="https://appmaster.io/api/_files/QsSz55Kp9QZnZyprJbMRcX/download/" alt="Projet Docker">
    <div class="projet-info">
        <h3>Déploiement Docker - Conteneur Apache2</h3>
        <p>
            Projet de TD BTS SIO SISR : création d’un conteneur Apache2 sur Debian avec Docker 13. 
            Déploiement d’une page HTML et accès via port forwarding pour tester le site web.
        </p>
        <p>
            <strong>Compétences mobilisées :</strong> gestion de conteneurs, configuration Linux, port forwarding, rédaction technique.
        </p>
        <a href="https://drive.google.com/uc?export=download&id=186RnUVEpQ9Bjw8Poa5fNFReg8up0FFhz" target="_blank" class="btn">Voir le projet</a>
    </div>
</div>


        </section>

        <h2 id="contact">Contactez-moi</h2>
        <section class="contact">
            <div class="contact-info">
                <p><strong>Email :</strong> <span class="email">esteban21240@gmail.com</span></p>
                <p><strong>Ville :</strong> <span class="ville">Dijon, Bourgogne-Franche-Comté</span></p>
            </div>
        </section>
        <h2 class="titre-langues">Langues que je maîtrise</h2>
<section class="langues">
    
    <div class="langue">
        <img src="https://flagcdn.com/w80/fr.png" alt="Français">
        <h3>Français</h3>
        <p>Langue maternelle — excellente maîtrise orale et écrite.</p>
    </div>

    <div class="langue">
        <img src="https://flagcdn.com/w80/es.png" alt="Espagnol">
        <h3>Espagnol</h3>
        <p>Niveau C1 — très bonne maîtrise de la langue dans un contexte personnel, scolaire et professionnel.</p>
    </div>

    <div class="langue">
        <img src="https://flagcdn.com/w80/gb.png" alt="Anglais">
        <h3>Anglais</h3>
        <p>Niveau B2 — excellente compréhension et expression, capable d'échanger avec fluidité.</p>
    </div>

</section>
<h2 id="Competences">Compétences</h2>
<section class="Competences">
    <div class="Competences">
        <h3>Docker – Bases maîtrisées</h3>
        <p>
            J’ai appris à créer et gérer des conteneurs à partir d’images, 
            à héberger un site web avec Apache2 dans un conteneur, 
            à utiliser Docker Compose pour orchestrer plusieurs services 
            et à comprendre l’organisation des fichiers YAML.
        </p>
    </div>
</section>


    </main>
</body>
</html>
