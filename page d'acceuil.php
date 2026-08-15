
<?php
session_start();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits du Terroir - Accueil</title>
    <link rel="stylesheet" href="styles.css">
    <script src="script.js"></script>

</head>
<body>
    
       
    <header class="header-container">
        <div class="logo">
            <a href="">
                <img src="Logo.png" alt="Logo Produits du Terroir">
            </a>
        </div>
        </nav> 
           
 <!-- Conteneur des icônes -->
 <div class="icons-container">
    <!-- Barre de recherche à droite -->
    <div class="search-bar">
        <form action="" method="get">
            <input type="text" name="q" placeholder="Rechercher">
            <button type="submit"><img src="Recherche.png" alt="Rechercher"></button>
        </form>
    </div>

    <div class="auth-panier">
        <a href="connexion.php">
            <img src="Compte.png" alt="Mon compte" >
        </a>
        <a href="panier.php">
            <img src="Panier.png" alt="Panier">
        </a>
    </div>
    </header>
  <!-- Barre de navigation centrée -->
<nav class="megamenu">
    <ul class="megamenu__nav-items">
        <li class="megamenu__nav-item"><a class="megamenu__nav-link" href="page d'acceuil.php">Accueil</a></li>
        <li class="megamenu__nav-item"><a class="megamenu__nav-link" href="Nos produits.php">Nos Produits</a></li>
        <li class="megamenu__nav-item"><a class="megamenu__nav-link" href="Contact.php">Contact</a></li>
        <li class="megamenu__nav-item"><a class="megamenu__nav-link" href="FAQ.php">FAQ</a></li>
    </ul>
</nav>
    <div class="pagebuilder-slide-wrapper" data-background-images='{}' data-background-type="Page Acc image.png"href="Nos produits.php">
        <!-- Overlay -->
        <div class="pagebuilder-overlay"></div>
    </div>

  <!-- Section À Propos -->
     <!-- Section À Propos -->
     <section class="about-section">
        <h2>À Propos de Produits du Terroir</h2>
        <p>Notre site a été créé en <strong>2020</strong> avec une mission claire : offrir aux amateurs de gastronomie des produits authentiques issus du terroir.</p>
        <p>Nous nous engageons à proposer une sélection de produits <strong>100% bio</strong>, cultivés de manière responsable et respectueuse de l'environnement.</p>
        <p>Parmi nos produits phares, retrouvez :</p>
        <ul>
            <li>Des huiles d'olive extra vierge pressées à froid</li>
            <li>Des miels purs récoltés dans des ruches naturelles</li>
            <li>Des herbes aromatiques sans additifs</li>
            <li>Des vinaigres artisanaux aux saveurs uniques</li>
        </ul>
        <p>Notre passion pour le terroir nous pousse à promouvoir une alimentation saine et durable, tout en soutenant les producteurs locaux.</p>
    </section>
<section class="featured-products">
    <h2>Nos Produits agricoles les plus utilisés</h2>
    <div class="products-container">
        <div class="product">
            <img src="l'huil d'olive.png" alt="Huile d'Olive Extra Vierge">
            <h3>Oliviers et huile d’olive</h3>
            <p class="price">L’huile d’olive de Kabylie est réputée pour sa saveur intense et son authenticité. Elle est appréciée pour : Son goût fruité et légèrement piquant.  Sa richesse en antioxydants et acides gras essentiels.  Son utilisation dans la cuisine traditionnelle et les soins corporels.
                Chaque goutte d’huile d’olive kabyle raconte une histoire de savoir-faire ancestral, une passion transmise depuis des générations pour offrir un produit d’exception, véritable reflet du terroir.</p> 
        </div>

        <div class="product">
            <img src="figues.png" alt="figues">
            <h3>Figues fraîches et sèches (Tazart)</h3>
            <p class="price">Les figues sont l’un des fruits les plus emblématiques de la Kabylie, cultivées depuis des siècles sur des terres fertiles baignant sous le soleil méditerranéen. Elles poussent naturellement sur des figuiers robustes, souvent plantés en terrasses sur les montagnes, où elles bénéficient d’un climat idéal.</p>
        </div>

        
    </div>
</section>
<section class="kabylie-derives">
    <h2>🌿 Best seller des produits derivés</h2>
    <div class="products-container">
        <!-- Vinaigre artisanal -->
        <div class="product">
            <img src="artisanal vinegar.png" alt="Vinaigre Artisanal">
            <h3>Vinaigre Artisanal</h3>
            <p class="description">Préparé selon une méthode ancestrale, offrant un goût riche et profond.</p>
            <p class="price">1200 DZD</p>
            
        </div>

        <!-- Tisane traditionnelle -->
        <div class="product">
            <img src="tisane.png" alt="Tisane de Montagne">
            <h3>Tisane de Montagne</h3>
            <p class="description">Mélange naturel de plantes sauvages récoltées à la main, idéal pour le bien-être.</p>
            <p class="price">800 DZD</p>
            
        </div>

        <!-- Miel pur de Kabylie -->
        <div class="product">
            <img src="un miel.png" alt="Miel Pur de Kabylie">
            <h3>Miel Pur de Kabylie</h3>
            <p class="description">Récolté dans des ruches naturelles, riche en bienfaits et saveurs uniques.</p>
            <p class="price">2000 DZD</p>
         
        </div>
    </div>
</section>
<div class="chatbot-container">
    <button class="chatbot-toggle">💬 Besoin d'aide ?</button>
    <div class="chatbot-window" id="chatbotWindow">
        <div class="chatbot-header">
            <h3>Assistant du Terroir</h3>
            <button class="chatbot-close">&times;</button>
        </div>
        <div class="chatbot-messages" id="chatbotMessages">
            <p class="bot-message">Bonjour ! Comment puis-je vous aider aujourd'hui ? 😊</p>
        </div>
        <div class="chatbot-input-container">
            <input type="text" id="chatbot-input" placeholder="Écrivez votre message..." />
            <button id="send-message">Envoyer</button>
        </div>
    </div>
</div>

<div class="footer-panel-container">
    <div class="footer-newsletter">
        <h5>📩 RESTEZ CONNECTÉ</h5>
        <p>Rejoignez la communauté produits terroir pour recevoir des idées de recettes et nos nouveautés, bénéficier d'offres exclusives...</p>
        
        <form class="newsletter-form" id="newsletter-form" action="inscription.php" method="POST">
            <input name="form_key" type="hidden" value="UgAYHgDRQcFWenLt">
            
            <div class="form-group">
                <label for="newsletter">
                    <input name="email" type="email" id="newsletter" placeholder="VotreEmail@example.com" required>
                </label>
            </div>

            <div class="actions">
                <button class="subscribe-btn" type="submit">S'inscrire</button>
            </div>
            
            <div class="policy-check">
                <input id="policy" type="checkbox" name="subscribe_email" required>
                <label for="policy">
                    J'accepte de recevoir des communications par e-mail.
                    
                </label>
            </div>
        </form>
    </div>
</div>

</div>
<footer class="footer-container">

    <div class="footer-social">
        <h6>🔗 Suivez-nous</h6>
        <div class="social-icons">
            <a href="https://www.facebook.com/OliviersCo.Officiel" class="social-link" target="_blank">
                <img src="facebook.png" alt="Facebook">
            </a>
            <a href="https://instagram.com/oliviersandco.france/" class="social-link" target="_blank">
                <img src="instagram.png" alt="Instagram">
            </a>
            <a href="https://www.youtube.com/channel/UC9M6pZhLg_htCf_aGsKgP-w" class="social-link" target="_blank">
                <img src="youtube.png" alt="YouTube">
            </a>
        </div>
    </div>
</footer>

<script>
  // Configuration du chatbot
  const OPENROUTER_KEY = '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';
  const cfg = {
    model: 'deepseek/deepseek-r1:free',
    temperature: 0.7,
    maxTokens: 900,
    maxHistory: 30
  };

  let chatHistory = [
    { role: 'assistant', content: 'Bonjour ! Comment puis-je vous aider aujourd\'hui ? 😊' }
  ];

  // Éléments du DOM
  const chatbotToggle = document.querySelector('.chatbot-toggle');
  const chatbotWindow = document.getElementById('chatbotWindow');
  const chatbotClose = document.querySelector('.chatbot-close');
  const chatbotMessages = document.getElementById('chatbotMessages');
  const chatbotInput = document.getElementById('chatbot-input');
  const sendMessageBtn = document.getElementById('send-message');

  // Fonctions utilitaires
  const timeNow = () => new Date().toLocaleTimeString('fr-FR', {hour:'2-digit', minute:'2-digit'});

  const addMessage = (role, content) => {
    const messageDiv = document.createElement('div');
    messageDiv.className = `${role}-message`;
    messageDiv.innerHTML = content;
    chatbotMessages.appendChild(messageDiv);
    chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
  };

  // Gestion des événements
  chatbotToggle.addEventListener('click', () => {
    chatbotWindow.classList.toggle('active');
  });

  chatbotClose.addEventListener('click', () => {
    chatbotWindow.classList.remove('active');
  });

  chatbotInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
      sendMessage();
    }
  });

  sendMessageBtn.addEventListener('click', sendMessage);

  async function sendMessage() {
    const message = chatbotInput.value.trim();
    if (!message) return;

    // Ajouter le message de l'utilisateur
    addMessage('user', message);
    chatHistory.push({ role: 'user', content: message });
    chatbotInput.value = '';

    // Afficher "Assistant tape..."
    const typingIndicator = document.createElement('div');
    typingIndicator.className = 'bot-message';
    typingIndicator.textContent = 'Assistant tape...';
    chatbotMessages.appendChild(typingIndicator);
    chatbotMessages.scrollTop = chatbotMessages.scrollHeight;

    try {
      const response = await fetch('https://openrouter.ai/api/v1/chat/completions', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${OPENROUTER_KEY}`
        },
        body: JSON.stringify({
          model: cfg.model,
          messages: [
            { 
              role: 'system', 
              content: 'Tu es un assistant serviable pour un site e-commerce de produits du terroir algérien. ' +
                      'Tu dois aider les clients avec des questions sur les produits, les commandes, les livraisons. ' +
                      'Sois courtois et concis. Les produits disponibles sont: huile d\'olive, figues, miel, vinaigre artisanal, tisanes.'
            },
            ...chatHistory
          ],
          max_tokens: cfg.maxTokens,
          temperature: cfg.temperature
        })
      });

      if (!response.ok) throw new Error('Erreur de réseau');

      const data = await response.json();
      const reply = data.choices[0].message.content.trim();

      // Supprimer l'indicateur de frappe et ajouter la réponse
      chatbotMessages.removeChild(typingIndicator);
      addMessage('bot', reply);
      chatHistory.push({ role: 'assistant', content: reply });

      // Limiter l'historique
      if (chatHistory.length > cfg.maxHistory) {
        chatHistory = chatHistory.slice(-cfg.maxHistory);
      }
    } catch (error) {
      chatbotMessages.removeChild(typingIndicator);
      addMessage('bot', `Désolé, une erreur s'est produite. Veuillez réessayer plus tard.`);
      console.error('Erreur du chatbot:', error);
    }
  }
</script>







</body>
</html>
    
    
