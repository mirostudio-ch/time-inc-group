<?php
/**
 * setup-content.php — Auto-create pages and sample posts on theme activation
 */
function tig_activation() {
  flush_rewrite_rules();

  // if (get_option('tig_content_created')) return;

  // --- Create "Home" front page ---
  if (!get_page_by_path('front-page')) {
    $front_id = wp_insert_post([
      'post_title'  => 'Home',
      'post_name'   => 'front-page',
      'post_type'   => 'page',
      'post_status' => 'publish',
    ]);
    update_option('page_on_front', $front_id);
    update_option('show_on_front', 'page');
  }

  // --- Create "News" posts page ---
  if (!get_page_by_path('news')) {
    $news_id = wp_insert_post([
      'post_title'  => 'News',
      'post_name'   => 'news',
      'post_type'   => 'page',
      'post_status' => 'publish',
    ]);
    update_option('page_for_posts', $news_id);
  }

  // --- Create legal pages ---
  $legal_pages = [
    [
      'title'   => 'Terms',
      'slug'    => 'terms',
      'content' => '<h2>Terms &amp; Conditions</h2><p>These terms and conditions govern your use of the Time Inc. Group website. By accessing this website, you agree to these terms in full.</p><h3>1. Use of Content</h3><p>All content on this website is the property of TIG Time Inc. Group and protected by international copyright laws. No reproduction, distribution, or modification of any content is permitted without prior written consent.</p><h3>2. Limitation of Liability</h3><p>Time Inc. Group shall not be liable for any indirect, incidental, or consequential damages arising from the use of this website.</p><h3>3. Governing Law</h3><p>These terms are governed by the laws of the United Arab Emirates. Any disputes shall be subject to the exclusive jurisdiction of the courts of Dubai.</p>',
    ],
    [
      'title'   => 'Imprint',
      'slug'    => 'imprint',
      'content' => '<h2>Legal Notice (Imprint)</h2><p><strong>TIG Time Inc. Group</strong></p><p>Dubai Media City Management Office<br>Building – 2<br>Dubai Media City, UAE</p><p>Email: <a href="mailto:hq@time-inc-group.com">hq@time-inc-group.com</a></p><h3>Representative Office Switzerland</h3><p>Email: <a href="mailto:repoffswitz@time-inc-group.com">repoffswitz@time-inc-group.com</a></p><h3>Disclaimer</h3><p>Despite careful content control, we assume no liability for the content of external links. The operators of the linked pages are solely responsible for their content.</p>',
    ],
  ];

  foreach ($legal_pages as $page) {
    if (!get_page_by_path($page['slug'])) {
      wp_insert_post([
        'post_title'   => $page['title'],
        'post_name'    => $page['slug'],
        'post_type'    => 'page',
        'post_status'  => 'publish',
        'post_content' => $page['content'],
      ]);
    }
  }

  // --- Helper: photo URLs ---
  $img  = home_url('/wp-content/themes/tig-theme/images/references/new/');
  $img2 = home_url('/wp-content/themes/tig-theme/images/references/new2/');
  $img3 = home_url('/wp-content/themes/tig-theme/images/references/new3/');
  $img4 = home_url('/wp-content/themes/tig-theme/images/references/new4/');

  // --- Create reference pages ---
  $reference_pages = [
    [
      'title'   => 'Urban Jürgensen',
      'slug'    => 'urban-jurgensen',
      'content' => '<div class="reference-article">
        <figure class="reference-article__hero-wrap">
          <img src="' . $img2 . 'uj-portrait.jpeg" alt="Peter Baumberger, Founder &amp; Owner Urban Jürgensen &amp; Sönner" class="reference-article__hero">
          <figcaption class="reference-article__hero-caption">Peter Baumberger, Founder &amp; Owner Urban Jürgensen &amp; Sönner</figcaption>
        </figure>
        <div class="reference-article__body">
          <h2 class="reference-article__heading">A launch with consequences</h2>
          <p class="reference-article__text">At the beginning of the 1980s, Peter Baumberger, the owner of the Urban Jürgensen &amp; Sönner brand and a trained master watchmaker, approached us and asked for help with the relaunch and re-establishment of the brand. On his farm near the manufactory, he owned about five containers filled with objects documenting Jürgensen\'s history, such as the hand-guilloché machine (for the dials).</p>
          <p class="reference-article__text">The brand\'s credo was also established relatively quickly.</p>
          <ul class="reference-article__list">
            <li>We are a collector\'s brand for watches</li>
            <li>We only produce 150 watches per model in the precious metals platinum, white gold, rose gold and yellow gold</li>
            <li>Each watch costs 150,000 Swiss francs</li>
            <li>We sell watches directly from the factory (without intermediaries to drive up the price)</li>
          </ul>
          <div class="reference-article__image-grid">
            <figure>
              <img src="' . $img2 . 'uj-collection.jpeg" alt="Urban Jürgensen Ref. 3" class="reference-article__img">
              <figcaption>The new Urban Jürgensen collection – Ref. 1, 2 and 3</figcaption>
            </figure>
            <figure>
              <img src="' . $img2 . 'uj-new-owners.jpeg" alt="New owners: Kari Voutilainen, Alex &amp; Andy Rosenfield" class="reference-article__img">
              <figcaption>New owners: Kari Voutilainen, Alex &amp; Andy Rosenfield</figcaption>
            </figure>
          </div>
          <div class="reference-article__image-grid">
            <figure>
              <img src="' . $img3 . 'uj-ref3.jpeg" alt="Urban Jurgensen Ref. 3" class="reference-article__img">
              <figcaption>Urban J&uuml;rgensen &amp; S&ouml;nner &mdash; Ref. 3</figcaption>
            </figure>
            <figure>
              <img src="' . $img3 . 'uj-pocket-watch.jpeg" alt="UJS Oval Pocket Watch" class="reference-article__img">
              <figcaption>UJS Oval Pocket Watch</figcaption>
            </figure>
          </div>
          <figure class="reference-article__image-wrap">
            <img src="' . $img3 . 'uj-derek-pratt.jpeg" alt="Derek Pratt" class="reference-article__img">
            <figcaption>Derek Pratt &mdash; inventor and designer of the UJS oval pocket watch</figcaption>
          </figure>
          <p class="reference-article__text">Calibers from Frederic Piguet were used, which were still freely available from the Swatch Group at the time. The Swatch Group stopped supplying Piguet movements to third parties without warning, as it had reserved them for Blancpain after acquiring the Blancpain brand from Jean-Claude Biver for 60 million Swiss francs in 1992.</p>
          <p class="reference-article__text">Between 1979 and 2010, the revival of the historic brand took place together with the English tourbillon watchmaker Derek Pratt. The construction of the P8 caliber also took place during this time.</p>
          <p class="reference-article__text">As the young, still unknown watchmaker Kari Voutilainen, he worked for Peter Baumberger in the 1990s. Baumberger\'s dream was to develop his own basic work that could be used multifunctionally. He hired Chronode (owner Jean-François Mojon), and his buddy Dr. Helmut Crott made the investment – an estimated 25 million Swiss francs that no one knew about.</p>
          <p class="reference-article__text">Completion of the Chronometer Detent Escapement P8 caliber project with Kari Voutilainen and Jean-François Mojon began, and the caliber was installed in the Ref. 9.</p>
          <p class="reference-article__text">After the sudden death of Baumberger (1939–2010) – he died of brain anorisma in his beloved manufactory – Dr. Helmut Crott officially took over the Urban Jürgensen &amp; Sönner brand in 2011 and repositioned it.</p>
          <p class="reference-article__text">After a good four years, a group of investors from Danish watch enthusiasts – former Nokia managers – took over the brand. It is the return of the brand to Danish hands and the realignment of design and marketing.</p>
          <p class="reference-article__text">Kari Voutilainen, together with the American Rosenfield family (Andrew and Alex Rosenfield), took over the traditional Danish-Swiss watch brand Urban Jürgensen in 2021. After a two-year break, Urban Jürgensen started in 2025.</p>
          <p class="reference-article__text">The brand lost its soul due to the change of ownership. Peter Baumberger was the soul of the Urban Jürgensen brand with Danish roots.</p>
        </div>
      </div>',
    ],
    [
      'title'   => 'Roger Dubuis',
      'slug'    => 'roger-dubuis',
      'content' => '<div class="reference-article">
        <figure class="reference-article__hero-wrap">
          <img src="' . $img2 . 'rd-portrait.jpeg" alt="Roger Dubuis" class="reference-article__hero">
          <figcaption class="reference-article__hero-caption">Roger Dubuis — Together we are stronger</figcaption>
        </figure>
        <div class="reference-article__body">
          <h2 class="reference-article__heading">Implementation of cooperations — &ldquo;Together we are stronger&rdquo;</h2>
          <p class="reference-article__text">Roger Dubuis was founded in 1995 by Roger Dubuis and Carlos Dias. Dubuis was a master watchmaker, Dias a Portuguese designer — an extroverted entrepreneur with a flair for grand gestures. Dias was a great watch collector and enthusiastic designer, an aesthete with an unmistakable style.</p>
          
          <figure class="reference-article__image-wrap">
            <img src="' . $img3 . 'rd-watch-early.jpeg" alt="First Roger Dubuis watches" class="reference-article__img">
            <figcaption>First Roger Dubuis watches &mdash; early collection</figcaption>
          </figure>
          <p class="reference-article__text">I met the then junior Guiseppe Santoni in Porto Rotondo at the Yacht Club — during a product presentation of Panerai. Guiseppe told me about his preference for luxury watches. So I brought Carlos and Guiseppe together, and together we developed a limited series of shoes and watch straps. Carlos was paid with Santoni shoes, Guiseppe with Roger Dubuis watches. Both were happy. A few years later, George Kern copied this idea for IWC.</p>
          <p class="reference-article__text">Dias shaped the brand until Richemont joined in 2008, after which the manufactory transformed from the baroque Dias style to today\'s hyper-expressive Excalibur style. The brand lost its soul and identity as a result.</p>
          <div class="reference-article__image-grid">
            <figure>
              <img src="' . $img2 . 'rd-dias-winery.jpeg" alt="Carlos Dias — Quinta da Pedra" class="reference-article__img">
              <figcaption>Carlos Dias at his winery Quinta da Pedra, Portugal</figcaption>
            </figure>
            <figure>
              <img src="' . $img2 . 'rd-chaumet-ceo.jpeg" alt="David Chaumet, CEO Roger Dubuis" class="reference-article__img">
              <figcaption>David Chaumet, today CEO of Roger Dubuis</figcaption>
            </figure>
          </div>
          <p class="reference-article__text">After leaving Roger Dubuis, Carlos Dias acquired the Portuguese winery Quinta da Pedra Alta — the only vineyard in the Douro with three granite Marcos Pombalinos, awarded to the best land during the delimitation of the port region in 1761. He wants to produce Portuguese Grand Crus that can compete with the famous nectars of Bordeaux and Burgundy.</p>
          <p class="reference-article__text">At the Monaco Yacht Show — Tourbillon Magazine was a sponsor — I met Carlos Dias again. I learned a lot from working with Carlos, and he also learned a lot from me. Life is always a give and take.</p>
        </div>
      </div>',
    ],
    [
      'title'   => 'Chopard L.U.C',
      'slug'    => 'chopard-luc',
      'content' => '<div class="reference-article">
        <figure class="reference-article__hero-wrap">
          <img src="' . $img . 'chopard-karl.jpeg" alt="Karl-Friedrich Scheufele, Chopard L.U.C" class="reference-article__hero">
          <figcaption class="reference-article__hero-caption">Karl-Friedrich Scheufele, Co-President Chopard</figcaption>
        </figure>
        <div class="reference-article__body">
          <h2 class="reference-article__heading">Launch of the high-end collection</h2>
          <p class="reference-article__text">The modern Chopard manufacture L.U.C began in 1996 with the creation of its own Haute Horlogerie workshop in Fleurier. Since then, L.U.C has developed into one of the most technically sophisticated manufacturing lines in Switzerland, characterized by in-house movements, Geneva seals, micro-rotor technology and high finissage.</p>
          <p class="reference-article__text">The initials L.U.C stand for Louis-Ulysse Chopard, the founder of 1860. After the takeover by the Scheufele family in 1963, Chopard began to reposition itself. The decisive step came in 1996, when Karl-Friedrich Scheufele decided to build up a real haute horlogerie manufactory – independent, vertically integrated and with its own calibers.</p>
          <div class="reference-article__image-grid reference-article__image-grid--3">
            <figure>
              <img src="' . $img2 . 'chopard-launch1.jpeg" alt="Chopard L.U.C Launch" class="reference-article__img">
              <figcaption>Launch event</figcaption>
            </figure>
            <figure>
              <img src="' . $img2 . 'chopard-launch2.jpeg" alt="Chopard L.U.C Collection" class="reference-article__img">
              <figcaption>High-end collection</figcaption>
            </figure>
            <figure>
              <img src="' . $img2 . 'chopard-launch3.jpeg" alt="Chopard L.U.C Details" class="reference-article__img">
              <figcaption>Manufacture details</figcaption>
            </figure>
          </div>
          <p class="reference-article__text">The foundation of the Chopard L.U.C collection was the calibre L.U.C 1.96 (1996) with a micro-rotor automatic movement, a 22K gold rotor, two barrel systems, Geneva finissage and COSC certification.</p>
          <div class="reference-article__image-grid">
            <figure>
              <img src="' . $img3 . 'chopard-luc1.jpeg" alt="Calibre L.U.C 1.96" class="reference-article__img">
              <figcaption>Calibre L.U.C 1.96 (1996) &mdash; the first inhouse movement</figcaption>
            </figure>
            <figure>
              <img src="' . $img3 . 'chopard-luc2.jpeg" alt="Chopard L.U.C 1860" class="reference-article__img">
              <figcaption>Chopard L.U.C 1860 &mdash; the first L.U.C wristwatch</figcaption>
            </figure>
          </div>
          <h2 class="reference-article__heading">The most important milestones</h2>
          <ul class="reference-article__list">
            <li><strong>1998:</strong> First L.U.C. production models with caliber 1.96</li>
            <li><strong>2000:</strong> Expansion of the manufactory, start of vertical integration</li>
            <li><strong>2003–2005:</strong> Introduction of further caliber families (e.g. 3.96, 4.96)</li>
            <li><strong>2006–2016:</strong> The Chopard L.U.C. line with complications and Geneva seal rises to the league of top manufacturers</li>
          </ul>
          <h2 class="reference-article__heading">Technical Highlights</h2>
          <ul class="reference-article__list">
            <li>L.U.C Quattro – 4-barrel system, 9-day power reserve</li>
            <li>L.U.C Chrono One – in-house Chronograph</li>
            <li>L.U.C Tourbillon – with Geneva Seal</li>
            <li>L.U.C XP – ultra-thin dress watch</li>
            <li>L.U.C Lunar One – Perpetual Calendar with Moon Phase</li>
          </ul>
          <p class="reference-article__text">As of 2007, the manufactory employed over 100 specialists in 15 professions and produced around 3000 L.U.C movements annually.</p>
          <h2 class="reference-article__heading">Why L.U.C is so relevant for collectors</h2>
          <ul class="reference-article__list">
            <li>Complete manufacturing expertise (development, production, finissage)</li>
            <li>High technical culture (micro-rotor, twin-barrel, repeater)</li>
            <li>Strict certifications (COSC, Poinçon de Genève)</li>
            <li>Undervalued in the market – compared to Patek, VC, AP often 20–40% cheaper with similar quality</li>
          </ul>
          <p class="reference-article__text">Our task was to provide expert support for the development of the L.U.C line and, at the same time, to develop adequate means of communication as well as to find new distribution channels.</p>
        </div>
      </div>',
    ],
    [
      'title'   => 'François-Paul Journe',
      'slug'    => 'francois-paul-journe',
      'content' => '<div class="reference-article">
        <figure class="reference-article__hero-wrap">
          <img src="' . $img4 . 'fpj-portrait2.jpg" alt="François-Paul Journe" class="reference-article__hero">
          <figcaption class="reference-article__hero-caption">François-Paul Journe, Founder Montres F.P. Journe</figcaption>
        </figure>
        <div class="reference-article__body">
          <h2 class="reference-article__heading">A multifunctional book</h2>
          <p class="reference-article__text">François-Paul Journe is one of the most influential independent watchmakers of the modern era – a radical innovator who has been consistently developing his own solutions since the 1980s and founded his Manufacture F.P. Journe in 1999 in Geneva.</p>
          <ul class="reference-article__list">
            <li><strong>Official company name:</strong> Montres Journe SA</li>
            <li><strong>Motto:</strong> Invenit et Fecit – Invented and manufactured. All movements are designed and built entirely in-house.</li>
            <li><strong>Relevance:</strong> Journe deliberately positions itself against the industry that uses ETA base calibers – it consistently builds its own systems.</li>
          </ul>
          
          <p class="reference-article__text">Montres Journe S.A. developed master watches such as the "Resonance Chronometer", in which two independent mechanical movements operate, whose balances synchronize each other.</p>
          <p class="reference-article__text">The "Tourbillon Souverain" with Remontoir d\'égalité (constant force) also caused a stir. In 2004, François-Paul Journe received the "Aiguille d\'Or" at the GPHG. The Sonnerie Souveraine earned the Aiguille d\'Or again in 2006 – no other watchmaker has won this award three times in a row.</p>
          <p class="reference-article__text">With the "Centigraphe Souverain" one measures hundredths of a second despite the 3 Hz movement. In 2008, F.P. Journe received the Aiguille d\'Or for the third time.</p>
          <figure class="reference-article__image-wrap">
            <img src="' . $img4 . 'fpj-resonance.jpg" alt="Chronometre a Resonance" class="reference-article__img">
            <figcaption>Chronom&egrave;tre &agrave; R&eacute;sonance &mdash; F.P. Journe&rsquo;s personal favourite</figcaption>
          </figure>
          <p class="reference-article__text">François-Paul Journe approached us with a book project/catalogue. In the book there was a fixed unchangeable part and a constantly changing catalogue section. Montres Journe S.A. still uses this communication tool today.</p>
          <div class="reference-article__pdf-wrap">
            <p class="reference-article__pdf-label">Montres F.P. Journe &mdash; Catalogue 2022&ndash;2026</p>
            <embed src="' . $img4 . 'fpj-catalogue.pdf" type="application/pdf" width="100%" height="700px" class="reference-article__pdf">
            <p class="reference-article__pdf-fallback"><a href="' . $img4 . 'fpj-catalogue.pdf" target="_blank" class="reference-article__pdf-link">&#8594; Open catalogue PDF in new tab</a></p>
          </div>
        </div>
      </div>',
    ],
    [
      'title'   => 'Omega',
      'slug'    => 'omega',
      'content' => '<div class="reference-article">
        <figure class="reference-article__hero-wrap">
          <img src="' . $img3 . 'omega-new-hero.jpeg" alt="Dr. Ernst Thomke, Turnaround Manager Omega" class="reference-article__hero">
          <figcaption class="reference-article__hero-caption">Dr. Ernst Thomke, Turnaround Manager – Swatch, Omega, later Bally</figcaption>
        </figure>
        <div class="reference-article__body">
          <h2 class="reference-article__heading">"Louis Brandt" – tribute to the founder of the Omega brand</h2>
          <p class="reference-article__text">In the 80s and 90s, Omega was unhappy. Nicolas G. Hayek, who has since passed away, brought Dr. Ernst Thomke to Omega as a "turnaround" manager. Thomke hired me for the Omega project team. The Omega brand was no longer in demand. So we went to the Omega collectors\' community and successfully maintained the brand there.</p>
          <p class="reference-article__text">With the new historical tribute collection "Louis Brandt" (Louis Brandt was the founder of Omega) we wanted to achieve an image transfer from the expensive Louis Brandt collection to Omega. The collection was created as a tribute to the company\'s founder, Louis Brandt (1825–1879), who founded the atelier in La Chaux-de-Fonds in 1848.</p>
          <p class="reference-article__text">The best documented model was the Louis Brandt De Luxe II – Perpetual Calendar (1991):</p>
          <ul class="reference-article__list">
            <li>Reference: 175.0302 / 1750300</li>
            <li>Case: 34 mm, yellow gold</li>
            <li>Movement: Calibre 1118 (based on ETA 2891A9), automatic</li>
            <li>Complications: perpetual calendar, moon phase</li>
            <li>Dial: Silver, fine-grained, Roman hour markers</li>
            <li>Today\'s price level: approx. 9,000–12,000 CHF (depending on condition)</li>
          </ul>
          <h2 class="reference-article__heading">Character of the collection</h2>
          <p class="reference-article__text">Limited Tribute Models; produced in two waves: ca. 1984 and 1991 (each in small quantities). Classic, elegant designs, often made of gold, with complications. Mechanical movements based on high-quality ETA calibers, some heavily decorated.</p>
          <p class="reference-article__text">The collection is not a precursor to modern Omega series, but an independent tribute project – a measure of brand care. Historically, it stands between the renaissance of mechanical watches after the quartz crisis and the later positioning of Omega as a high-end brand with coaxial technology.</p>
          <figure class="reference-article__image-wrap">
            <img src="' . $img4 . 'omega-lb-perpetual.jpg" alt="Omega Louis Brandt De Luxe II Perpetual Calendar" class="reference-article__img">
            <figcaption>Louis Brandt De Luxe II &mdash; Perpetual Calendar (1991), yellow gold, 34 mm</figcaption>
          </figure>
          <div class="reference-article__image-grid">
            <figure>
              <img src="' . $img4 . 'omega-lb-3.jpg" alt="Omega Louis Brandt" class="reference-article__img">
              <figcaption>Louis Brandt collection</figcaption>
            </figure>
            <figure>
              <img src="' . $img4 . 'omega-lb-4.jpg" alt="Omega Louis Brandt movement" class="reference-article__img">
              <figcaption>Movement detail</figcaption>
            </figure>
          </div>
          <div class="reference-article__image-grid reference-article__image-grid--3">
            <figure>
              <img src="' . $img4 . 'omega-lb-5.jpg" alt="Omega Louis Brandt dial" class="reference-article__img">
              <figcaption>Dial detail</figcaption>
            </figure>
            <figure>
              <img src="' . $img4 . 'omega-lb-6.jpg" alt="Omega Louis Brandt" class="reference-article__img">
              <figcaption>Louis Brandt reference</figcaption>
            </figure>
            <figure>
              <img src="' . $img4 . 'omega-lb-7.jpg" alt="Omega Louis Brandt gold" class="reference-article__img">
              <figcaption>Yellow gold case</figcaption>
            </figure>
          </div>
          <figure class="reference-article__image-wrap">
            <img src="' . $img4 . 'omega-lb-8.jpg" alt="Omega Louis Brandt caseback" class="reference-article__img">
            <figcaption>Caseback &mdash; Louis Brandt signature engraving</figcaption>
          </figure>
          <p class="reference-article__text">The "Louis Brandt" watch collection no longer exists as an active line today – it was a historic tribute collection for the rescue of the Omega brand in the 1980s and early 1990s.</p>
        </div>
      </div>',
    ],
    [
      'title'   => 'Nicolas G. Hayek',
      'slug'    => 'nicolas-hayek',
      'content' => '<div class="reference-article">
        <figure class="reference-article__hero-wrap">
          <img src="' . $img . 'hayek-portrait.jpeg" alt="Dr. h.c. Nicolas G. Hayek, Swatch Group" class="reference-article__hero">
          <figcaption class="reference-article__hero-caption">Dr. h.c. Nicolas G. Hayek (1928–2010), Founder &amp; CEO Swatch Group</figcaption>
        </figure>
        <div class="reference-article__body">
          <h2 class="reference-article__heading">Swatch Group – advisor to a visionary entrepreneur</h2>
          <p class="reference-article__text">Nicolas G. Hayek (born February 19, 1928 in Beirut, Lebanon; † June 28, 2010 in Biel/Bienne) was one of the most consequential figures in the history of the Swiss watch industry – the man who saved it from collapse and built the world\'s largest watchmaking group.</p>
          <p class="reference-article__text">During my active time as a journalist, I had focused on the topic of Hayek (before 1998 SMH – Société de Microélectronique et d\'Horlogerie, today Swatch Group) vs. Rupert (Richemont). I was able to place publications on this topic as a freelance journalist for <strong>FACTS</strong>, a Swiss news magazine published from 1995 to 2007 by the Tamedia publishing house – one of the most important political and economic weekly magazines in Switzerland.</p>
          <p class="reference-article__text">I had always obtained statements from these two "heavyweights of the watch industry" by telephone. For years, I had never met either company in person.</p>
          <figure class="reference-article__image-wrap">
            <img src="' . $img3 . 'hayek-smart.jpeg" alt="Nicolas G. Hayek in his Smart car" class="reference-article__img">
            <figcaption>Nicolas G. Hayek &mdash; proud driver of his Smart car</figcaption>
          </figure>
          <h2 class="reference-article__heading">The meeting at the Hotel Widder</h2>
          <p class="reference-article__text">One day, I received an invitation from a private bank to the Hotel Widder in Zurich as part of my journalistic work. The sensation of the evening was Nicolas G. Hayek, who talked about the life of the entrepreneur.</p>
          <p class="reference-article__text">After the presentation, as he walked down the stairs from the stage, I approached him and introduced myself: "Karl Heinz Nuber is my name." He wanted to attack me, but his co-workers held him back. "You are the pig dog who constantly hits me in the pan in the media," said Hayek. "That is your point of view, Mr. Hayek – may I still give you my business card?" I gave him the business card.</p>
          <p class="reference-article__text">In the evening I received a call from Mr. Hayek. "Mr. Nuber, I wanted to apologize to you for my behavior, may I do something good for you, I would like to invite you to my home." I replied: "I am happy to accept your apologies and your invitation. However, I have heard from colleagues that you have a flap in the living room where you dispose of journalists you don\'t like into Lake Hallwil." Laughter from Mr. Hayek. From that moment on, the ice was broken.</p>
          <h2 class="reference-article__heading">A long and fruitful collaboration</h2>
          <p class="reference-article__text">In the future, Mr. Hayek always booked me before product launches and encouraged me again and again to express my personal opinion – even though he was very impulsive and temperamental – because he always received answers from employees that he wanted to hear. He valued honest, independent perspective.</p>
          <p class="reference-article__text">Over time, Mr. Hayek offered me positions several times, even though I felt very comfortable as a consultant and journalist.</p>
          <ul class="reference-article__list">
            <li><strong>CEO of Breguet:</strong> "Mr. Hayek, it\'s a great honour for me, but it\'s not good when a baby has two fathers!" He usually didn\'t accept rejections.</li>
            <li><strong>International CI Enforcement:</strong> Control and enforcement of the corporate identity of all brands within the group. I had the corresponding experience at Zintzmeyer &amp; Lux in Zurich and London – and I was even invited by Harvard managers to publish "Management by Corporate Identity." The offer would have appealed to me, but I didn\'t want a CEO above me.</li>
            <li><strong>Corporate level interface:</strong> Interface between him and his son "Nicky-Boy." This time too, I refused – and "Nicky-Boy" saw his position endangered from that moment on.</li>
          </ul>
          <p class="reference-article__text">Despite these three rejections, Mr. Hayek booked me again and again and appreciated my opinion.</p>
          <div class="reference-article__image-grid">
            <figure>
              <img src="' . $img3 . 'hayek-family1.jpeg" alt="Nicolas G. Hayek with wife Marianne" class="reference-article__img">
              <figcaption>Nicolas G. Hayek with his wife Marianne</figcaption>
            </figure>
            <figure>
              <img src="' . $img3 . 'hayek-family2.jpeg" alt="Nicolas G. Hayek family portrait" class="reference-article__img">
              <figcaption>Family portrait</figcaption>
            </figure>
          </div>
          <h2 class="reference-article__heading">A lasting legacy</h2>
          <p class="reference-article__text">When Mr. Hayek died of heart failure on June 28, 2010 at the age of 82 at the corporate headquarters in Biel/Bienne, it was a shock for me. The world lost a unique entrepreneurial personality. The decisions he made based on his gut were always the right ones.</p>
          <p class="reference-article__text">For me, Mr. Hayek still lives – in my heart. I talk to him every day and also exchange ideas.</p>
        </div>
      </div>',
    ],
    [
      'title'   => 'Davidoff',
      'slug'    => 'davidoff',
      'content' => '<div class="reference-article">
        <figure class="reference-article__hero-wrap">
          <img src="' . $img2 . 'dav-hero.jpeg" alt="Dr. Ernst Schneider and Zino Davidoff" class="reference-article__hero">
          <figcaption class="reference-article__hero-caption">Dr. Ernst Schneider and Zino Davidoff — Oettinger AG, 2016</figcaption>
        </figure>
        <div class="reference-article__body">
          <h2 class="reference-article__heading">From Geneva to the World — The Davidoff Story</h2>
          <p class="reference-article__text">Davidoff cigars originated from the life story of Zino Davidoff — the &ldquo;King of Cigars&rdquo; — from a small tobacco shop in Geneva, developing into a global luxury brand thanks to the charismatic visionary Dr. Ernst Schneider.</p>
          <figure class="reference-article__image-wrap">
            <img src="' . $img2 . 'dav-shop.jpeg" alt="Where the Davidoff adventure began" class="reference-article__img">
            <figcaption>This is where the Davidoff adventure began — Geneva</figcaption>
          </figure>
          <h2 class="reference-article__heading">The Château Series — 1946</h2>
          <p class="reference-article__text">In 1946, Zino Davidoff launched the legendary Château series, named after the great Bordeaux wineries — Château Latour, Château Margaux, Château Mouton Rothschild, Château Haut-Brion. Davidoff became synonymous with luxury, perfection and a culture of enjoyment. Zino also invented the humidor to store cigars optimally.</p>
          <div class="reference-article__image-grid reference-article__image-grid--3">
            <figure>
              <img src="' . $img2 . 'dav-chateau-latour.jpeg" alt="Château Latour" class="reference-article__img">
              <figcaption>Château Latour</figcaption>
            </figure>
            <figure>
              <img src="' . $img2 . 'dav-chateau-brion.jpeg" alt="Château Brion" class="reference-article__img">
              <figcaption>Château Brion</figcaption>
            </figure>
            <figure>
              <img src="' . $img2 . 'dav-margaux.jpeg" alt="Château Margaux" class="reference-article__img">
              <figcaption>Château Margaux</figcaption>
            </figure>
          </div>
          <h2 class="reference-article__heading">The Cuba Years — 1967 to 1990</h2>
          <p class="reference-article__text">In 1967, Zino Davidoff partnered with the Cuban state-owned company Cubatabaco to produce his own line in Cuba under the brand name DAVIDOFF. The premium cigars were produced in the legendary El Laguito — the same manufactory that produced Cohiba for Fidel Castro. The Davidoff formats (No. 1, No. 2, Ambassadrice) were first launched in 1968 and became one of the most sought-after Havana lines worldwide.</p>
          <div class="reference-article__image-grid">
            <figure>
              <img src="' . $img2 . 'dav-nr1.jpeg" alt="Davidoff Nr. 1, 1978" class="reference-article__img">
              <figcaption>Davidoff Nr. 1 — vintage 1978</figcaption>
            </figure>
            <figure>
              <img src="' . $img2 . 'dav-cuba-nr2.jpeg" alt="Cuba Davidoff Nr. 2" class="reference-article__img">
              <figcaption>Cuba Davidoff Nr. 2</figcaption>
            </figure>
          </div>
          <p class="reference-article__text">In the late 1980s, quality conflicts arose between Davidoff and Cubatabaco. Davidoff ended the collaboration and publicly destroyed the remaining Havana stock. Production moved to the Dominican Republic.</p>
          <h2 class="reference-article__heading">Dr. Ernst Schneider &amp; the Dominican Republic</h2>
          <p class="reference-article__text">Dr. Ernst Schneider — CEO of Oettinger AG Switzerland and a visionary luxury goods entrepreneur — took over the Davidoff brand and relocated production to the Dominican Republic. The partnership with master blender Hendrik Kelner and his family became the key to the brand\'s global success. The cigars produced there achieved a quality superior to many Cuban products.</p>
          <div class="reference-article__image-grid">
            <figure>
              <img src="' . $img2 . 'dav-kelner.jpeg" alt="Hendrik Kelner and son" class="reference-article__img">
              <figcaption>Hendrik Kelner with his son Hendrik Kelner Jr., Santiago, Dominican Republic</figcaption>
            </figure>
            <figure>
              <img src="' . $img2 . 'dav-factory.jpeg" alt="Davidoff Factory" class="reference-article__img">
              <figcaption>TABADOM facility — Villa González, Dominican Republic</figcaption>
            </figure>
          </div>
          <p class="reference-article__text">The partnership with the Kelner family remains the backbone of the brand to this day. Hendrik Kelner Jr. continues the legacy of his father at the Dominican production headquarters.</p>
          <figure class="reference-article__image-wrap">
            <img src="' . $img2 . 'dav-hq-dr.jpeg" alt="Production HQ Dominican Republic" class="reference-article__img">
            <figcaption>The production headquarters in the Dominican Republic</figcaption>
          </figure>
        </div>
      </div>',
    ],

    [
      'title'   => 'Joseph Chevalier',
      'slug'    => 'joseph-chevalier',
      'content' => '<div class="reference-article">
        <figure class="reference-article__hero-wrap">
          <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/1_Miguel-Rodriguez_Festina_Lotus-Gruppe-1024x683.jpg" alt="Miguel Rodriguez, Festina Lotus Group" class="reference-article__hero">
          <figcaption class="reference-article__hero-caption">Miguel Rodriguez, President &mdash; Festina Lotus Group</figcaption>
        </figure>
        <div class="reference-article__body">
          <h2 class="reference-article__heading">From a mass product to a tourbillon universe</h2>
          <p class="reference-article__text">Michael Harer, owner of Michael Harer Uhren GmbH in Pforzheim &mdash; the German city of gold &mdash; inherited from his deceased father the then insignificant watch brand &ldquo;J. Chevalier&rdquo;, equipped with mainly quartz movements, which was sold through mail order companies. It was a mass product.</p>
          <p class="reference-article__text">In 1998, I visited the J. Chevalier booth at Baselworld and met Michael Harer personally. For me it was like a &ldquo;d&eacute;j&agrave; vu&rdquo; &mdash; in my decades of experience in the watch industry, I remembered a Geneva watchmaker named Joseph Chevalier.</p>
          <p class="reference-article__text">Harer commissioned me &mdash; together with the advertising agency FD AG in the Rhine Valley &mdash; to produce a book containing the story of Joseph Chevalier. Two years of research with twenty journalists revealed that Joseph Chevalier really existed. From 1761 onwards, he lived as &ldquo;Ma&icirc;tre de Horloger&rdquo; in Geneva, La Tour de l&rsquo;lle in the picturesque district of Saint-Gervais on the right bank of the Rh&ocirc;ne, where watchmaking had settled.</p>
          <figure class="reference-article__image-wrap">
            <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/2_Book-Joseph-Chevalier-700x1024.jpeg" alt="Book Joseph Chevalier" class="reference-article__img">
            <figcaption>Book &ldquo;Joseph Chevalier&rdquo; &mdash; two years of research, twenty journalists</figcaption>
          </figure>
          <h2 class="reference-article__heading">Joseph Chevalier &mdash; Ma&icirc;tre Horloger, Gen&egrave;ve 1741</h2>
          <div class="reference-article__image-grid">
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/3__Joseph-Chevalier-Maitre-Horloger-Geneve-1741-768x1024.jpeg" alt="Joseph Chevalier, Maitre Horloger, Geneve 1741" class="reference-article__img">
              <figcaption>Joseph Chevalier &mdash; Ma&icirc;tre Horloger, Gen&egrave;ve 1741</figcaption>
            </figure>
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/4_Original-Spindel-movement-for-pocket-watches-from-Joseph_Chevalier_manufactured-ca.-1790.jpg" alt="Original spindle movement, ca. 1790" class="reference-article__img">
              <figcaption>Original spindle movement for pocket watches, ca. 1790</figcaption>
            </figure>
          </div>
          <div class="reference-article__image-grid reference-article__image-grid--3">
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/5_Early-Pocket-Watch-signed-by-Joseph-Chevalier.jpg" alt="Early pocket watch by Joseph Chevalier" class="reference-article__img">
              <figcaption>Early pocket watch signed by Joseph Chevalier</figcaption>
            </figure>
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/6_Early-TULIP-Pocketwatch-signed-by-Joseph-Chevalier-Paris-1024x1024.jpg" alt="Early Tulip pocketwatch, Paris" class="reference-article__img">
              <figcaption>Early Tulip pocketwatch &mdash; Paris</figcaption>
            </figure>
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/9_The-Special-limited-Chevalier-Edition-1742-1024x768.jpeg" alt="Special limited Chevalier Edition 1742" class="reference-article__img">
              <figcaption>Special limited Edition 1742</figcaption>
            </figure>
          </div>
          <p class="reference-article__text">Due to this historical background, the Joseph Chevalier brand was catapulted from an inexpensive mass product into the elite tourbillon universe. The new positioning demanded significant brand investments, and capital was sought from external sources. Management consultant Dr. Nikolas Papakostas in Heerbrugg stepped in with initial start-up financing. However, the financing was not repaid by Harer.</p>
          <h2 class="reference-article__heading">Baselworld 2001 &mdash; The Relaunch</h2>
          <p class="reference-article__text">The new foundation of the brand was initiated by Michael Harer Uhren GmbH in Pforzheim. At Baselworld 2001, Harer presented three new special editions with manual winding in honor of Joseph Chevalier. In 2002, the world premiere of a tourbillon under the Joseph Chevalier label followed. A ladies&rsquo; tourbillon was presented at Baselworld 2002 &mdash; a world premiere.</p>
          <div class="reference-article__image-grid reference-article__image-grid--3">
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/8a_Launch-of-a-worldpremiere-at-the-Baselworld-2002-1006x1024.jpeg" alt="Launch at Baselworld 2002" class="reference-article__img">
              <figcaption>World premiere &mdash; Baselworld 2002</figcaption>
            </figure>
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/8b_Ladies-Tourbillon_2002_2-1024x568.jpeg" alt="Ladies Tourbillon 2002" class="reference-article__img">
              <figcaption>Ladies Tourbillon 2002</figcaption>
            </figure>
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/8c_Chronograph-Worldpremiere_2002_3-1024x519.jpeg" alt="Chronograph World Premiere 2002" class="reference-article__img">
              <figcaption>Chronograph World Premiere 2002</figcaption>
            </figure>
          </div>
          <div class="reference-article__image-grid">
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/9a_Joseph_Chevalier_Ref_33_1760_23_Tourbillon.jpg" alt="Joseph Chevalier Tourbillon Ref 33" class="reference-article__img">
              <figcaption>Joseph Chevalier &mdash; Ref. 33 / 1760.23 Tourbillon</figcaption>
            </figure>
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/9b_JC_Tourbillon_back_Movement-with-typical-Joseph-Chevalier-floral-designs.jpg" alt="JC Tourbillon movement with floral designs" class="reference-article__img">
              <figcaption>Tourbillon movement with typical floral designs</figcaption>
            </figure>
          </div>
          <h2 class="reference-article__heading">The Rolf Hess Chapter &mdash; St. Moritz, 2003</h2>
          <p class="reference-article__text">In November 2003, a Pforzheim newspaper reported that the GmbH was insolvent. Mannheim lawyer Tobias Hoefer was appointed as provisional insolvency administrator. Financier Rolf Hess promised to expand the Swiss watch brand and had already acquired a majority stake. In 2003, as part of the &ldquo;White Turf&rdquo; horse race sponsorship, Hess had a 1934 Rolls Royce Phantom driven up in the snow of St. Moritz &mdash; once built for the Egyptian King Farouk.</p>
          <div class="reference-article__image-grid">
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/7_Rolf-Hess-clever-financial-acrobat-819x1024.jpg" alt="Rolf Hess" class="reference-article__img">
              <figcaption>Rolf Hess &mdash; financial investor</figcaption>
            </figure>
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/7a_Rolls-Royce-Phantom-II.jpg" alt="1934 Rolls Royce Phantom, St. Moritz White Turf" class="reference-article__img">
              <figcaption>1934 Rolls Royce Phantom &mdash; St. Moritz, White Turf 2003</figcaption>
            </figure>
          </div>
          <p class="reference-article__text">Everything that Rolf Hess touched looked dazzling at first glance &mdash; his noble offices on Zurich&rsquo;s Stadthausquai, his futuristic eleven-storey business tower in Frauenfeld, his investments in luxury brands. Yet the financing ultimately proved unsustainable. At Baselworld 2004, Harer once again made a highly acclaimed appearance with Joseph Chevalier chronographs, pocket watches and tourbillons.</p>
          <h2 class="reference-article__heading">Festina Group takes over &mdash; 2004</h2>
          <p class="reference-article__text">Joseph Chevalier is now a Festina brand, managed by the Swiss company Joseph Chevalier Montres SA, with clear group integration through Miguel Rodriguez. Jean-Claude Schwarz, CEO of Soprod SA, informed me that Rodriguez had acquired the brand. Schwarz knew that the brand could not be relaunched without the complete story &mdash; so he brought me in as the author of the Joseph Chevalier book.</p>
          <figure class="reference-article__image-wrap">
            <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/9_Jean-Claude-Schwarz_Manager-of-H5.webp" alt="Jean-Claude Schwarz" class="reference-article__img">
            <figcaption>Jean-Claude Schwarz &mdash; CEO Soprod SA</figcaption>
          </figure>
          <p class="reference-article__text">The brand is now part of a mid-luxury portfolio that Festina strategically uses to position classic Swiss heritage narratives in the mid-price segment. The exact purchase price has not been publicly disclosed. According to the new Joseph Chevalier website, the brand&rsquo;s value was not fully recognized: while previous owners had focused on high-end complications (tourbillons), Rodriguez repositioned the brand in the affordable mid-segment.</p>
          <div class="reference-article__image-grid">
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/10a_Screenshot-Website-Joseph-Chevalier_2026_1-1024x640.png" alt="Joseph Chevalier website 2026" class="reference-article__img">
              <figcaption>Joseph Chevalier website 2026</figcaption>
            </figure>
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/10b_Screenshot-Website-Joseph-Chevalier-2026_2-1024x640.png" alt="Joseph Chevalier website 2026" class="reference-article__img">
              <figcaption>Current brand positioning</figcaption>
            </figure>
          </div>
          <h2 class="reference-article__heading">The new collection &mdash; Vall&eacute;e de Joux</h2>
          <div class="reference-article__image-grid reference-article__image-grid--3">
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/11a_JC_new-collection_Vaulion_1.png" alt="JC new collection Vaulion" class="reference-article__img">
              <figcaption>Vaulion</figcaption>
            </figure>
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/11b_JC_new-collection_Chatel_2.png" alt="JC new collection Chatel" class="reference-article__img">
              <figcaption>Chatel</figcaption>
            </figure>
            <figure>
              <img src="https://www.time-inc-group.com/wp-content/uploads/2026/08/11c_JC_new-collection_Chasseron_3.png" alt="JC new collection Chasseron" class="reference-article__img">
              <figcaption>Chasseron</figcaption>
            </figure>
          </div>
          <h2 class="reference-article__heading">Ownership Timeline</h2>
          <ul class="reference-article__list">
            <li><strong>1761:</strong> Joseph Chevalier active as Ma&icirc;tre de Horloger in Geneva</li>
            <li><strong>1970s/80s:</strong> Brand origin &mdash; early commercial register traces, Michael Harer Uhren GmbH, Pforzheim</li>
            <li><strong>1998:</strong> TIG engagement &mdash; Baselworld, brand repositioning begins</li>
            <li><strong>2001:</strong> Relaunch at Baselworld &mdash; three limited special editions</li>
            <li><strong>2002:</strong> World premiere of Ladies Tourbillon</li>
            <li><strong>2003:</strong> Insolvency proceedings &mdash; Rolf Hess involvement</li>
            <li><strong>2004:</strong> Acquisition by Miguel Rodriguez / Festina Group</li>
            <li><strong>2004&ndash;2026:</strong> Consolidation under Festina Group</li>
          </ul>
        </div>
      </div>',
    ],

  ];

  foreach ($reference_pages as $page) {
    $existing = get_page_by_path($page['slug']);
    if ($existing) {
      wp_update_post([
        'ID'           => $existing->ID,
        'post_title'   => $page['title'],
        'post_content' => $page['content'],
      ]);
    } else {
      wp_insert_post([
        'post_title'   => $page['title'],
        'post_name'    => $page['slug'],
        'post_type'    => 'page',
        'post_status'  => 'publish',
        'post_content' => $page['content'],
      ]);
    }
  }

  // --- Create sample news posts ---
  $sample_posts = [
    [
      'title'   => 'TIG Expands Strategic Consulting in the Middle East',
      'date'    => '2026-03-15 10:00:00',
      'content' => '<p>Time Inc. Group strengthens its presence in the Gulf region with new brand consulting partnerships, focusing on luxury watch distribution and market positioning.</p><p>The expansion includes strategic alliances with regional distributors and retail networks, leveraging TIG\'s 50+ years of expertise in the luxury watch industry to open new markets across the Middle East and North Africa.</p><p>This initiative underscores TIG\'s commitment to providing tailor-made 360-degree consultation services that bridge European craftsmanship with emerging luxury markets.</p>',
      'excerpt' => 'Time Inc. Group strengthens its presence in the Gulf region with new brand consulting partnerships, focusing on luxury watch distribution and market positioning.',
    ],
    [
      'title'   => 'Tourbillon Magazine — New Digital Edition Launched',
      'date'    => '2026-02-10 09:00:00',
      'content' => '<p>The latest edition of Tourbillon Magazine is now available online, featuring exclusive interviews with independent watchmakers and in-depth brand profiles.</p><p>This digital edition showcases the finest in contemporary horology, with features on emerging independent brands, technical innovation in movement design, and the latest trends in luxury watch collecting.</p><p>Visit <a href="https://tourbillon-magazine.com" target="_blank">Tourbillon-Magazine.com</a> to read the latest edition.</p>',
      'excerpt' => 'The latest edition of Tourbillon Magazine is now available online, featuring exclusive interviews with independent watchmakers and in-depth brand profiles.',
    ],
    [
      'title'   => 'Partnership with Swiss Watch Industry Leaders',
      'date'    => '2026-01-20 08:00:00',
      'content' => '<p>TIG announces new collaboration with leading Swiss manufacture brands, offering end-to-end sales strategy and global marketing solutions.</p><p>The partnership brings together TIG\'s extensive international network with Switzerland\'s finest watchmaking traditions, creating unprecedented opportunities for brand growth and global distribution.</p>',
      'excerpt' => 'TIG announces new collaboration with leading Swiss manufacture brands, offering end-to-end sales strategy and global marketing solutions.',
    ],
  ];

  foreach ($sample_posts as $post_data) {
    $existing = get_page_by_title($post_data['title'], OBJECT, 'post');
    if (!$existing) {
      wp_insert_post([
        'post_title'   => $post_data['title'],
        'post_type'    => 'post',
        'post_status'  => 'publish',
        'post_date'    => $post_data['date'],
        'post_content' => $post_data['content'],
        'post_excerpt' => $post_data['excerpt'],
      ]);
    }
  }

  update_option('tig_content_created', true);
}
add_action('after_switch_theme', 'tig_activation');

// --- Reset mechanism ---
function tig_reset_content() {
  if (isset($_GET['theme_reset_content']) && $_GET['theme_reset_content'] === '1' && current_user_can('manage_options')) {
    delete_option('tig_content_created');

    $posts = get_posts(['post_type' => 'post', 'numberposts' => -1, 'post_status' => 'any']);
    foreach ($posts as $p) { wp_delete_post($p->ID, true); }

    $pages = ['front-page', 'news', 'terms', 'imprint', 'urban-jurgensen', 'roger-dubuis', 'chopard-luc', 'francois-paul-journe', 'omega', 'nicolas-hayek', 'davidoff'];
    foreach ($pages as $slug) {
      $page = get_page_by_path($slug);
      if ($page) { wp_delete_post($page->ID, true); }
    }

    tig_activation();
    wp_redirect(admin_url());
    exit;
  }
}
add_action('admin_init', 'tig_reset_content');

// --- Quick update hook: visit /wp-admin/?update_references=1 to refresh all reference pages ---
function tig_update_reference_pages() {
  if (isset($_GET['update_references']) && $_GET['update_references'] === '1' && current_user_can('manage_options')) {
    flush_rewrite_rules();
    $img  = home_url('/wp-content/themes/tig-theme/images/references/new/');
    $img2 = home_url('/wp-content/themes/tig-theme/images/references/new2/');
  $img3 = home_url('/wp-content/themes/tig-theme/images/references/new3/');
  $img4 = home_url('/wp-content/themes/tig-theme/images/references/new4/');
    // Re-run activation to create/update all reference pages
    tig_activation();
    wp_redirect(admin_url('edit.php?post_type=page&updated=references'));
    exit;
  }
}
add_action('admin_init', 'tig_update_reference_pages');

