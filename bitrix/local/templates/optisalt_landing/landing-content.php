<!-- В шаблоне Bitrix используется та же структура, что и в статической версии лендинга. -->
<header class="site-header">
  <div class="container header-row">
    <a class="brand" href="#top" aria-label="На главную">
      <span class="brand-mark"></span>
      <span>ОПТИСАЛТ</span>
    </a>

    <button class="menu-toggle" type="button" aria-label="Открыть меню" aria-expanded="false">
      <span></span>
      <span></span>
      <span></span>
    </button>

    <nav class="main-nav" aria-label="Основная навигация">
      <a href="#benefits">Преимущества</a>
      <a href="#composition">Состав</a>
      <a href="#usage">Как принимать</a>
      <a href="#faq">FAQ</a>
    </nav>

    <a class="button button-small" href="#order">Заказать</a>
  </div>
</header>

<main id="top">
  <section class="hero">
    <div class="container hero-grid">
      <div class="hero-copy">
        <p class="eyebrow">Complex SW</p>
        <h1>Свобода движения каждый день</h1>
        <p class="hero-text">
          Формула для комплексной поддержки суставов, связок и хрящевой ткани в удобном формате
          одного приема в день.
        </p>
        <div class="hero-actions">
          <a class="button" href="#order">Купить сейчас</a>
          <a class="button button-ghost" href="#composition">Изучить состав</a>
        </div>
        <ul class="hero-points" aria-label="Ключевые преимущества">
          <li>Глюкозамин</li>
          <li>Хондроитин</li>
          <li>Коллаген</li>
        </ul>
      </div>

      <picture class="hero-product">
        <source srcset="<?= SITE_TEMPLATE_PATH ?>/assets/images/hero-jar.webp" type="image/webp" />
        <img
          src="<?= SITE_TEMPLATE_PATH ?>/assets/images/hero-jar.png"
          alt="Банка Complex SW Суставы"
          width="761"
          height="1036"
        />
      </picture>
    </div>
  </section>

  <section class="intro section">
    <div class="container intro-grid">
      <picture class="media-card intro-media">
        <source srcset="<?= SITE_TEMPLATE_PATH ?>/assets/images/knee-water.webp" type="image/webp" />
        <img
          src="<?= SITE_TEMPLATE_PATH ?>/assets/images/knee-water.png"
          alt="Схематичное изображение коленного сустава"
          loading="lazy"
        />
      </picture>

      <div class="section-copy">
        <p class="eyebrow eyebrow-blue">Почему суставам нужна поддержка</p>
        <h2>Комфорт движения начинается с ежедневного ухода</h2>
        <p>
          Суставы ежедневно испытывают нагрузку во время ходьбы, спорта и обычных бытовых дел.
          Комплекс помогает поддерживать хрящевую ткань, эластичность связок и общий комфорт движения.
        </p>
        <a class="text-link" href="#benefits">Посмотреть, как работает формула</a>
      </div>
    </div>
  </section>

  <section class="benefits section" id="benefits">
    <div class="container">
      <div class="section-heading centered">
        <p class="eyebrow eyebrow-blue">4 шага поддержки</p>
        <h2>Что делает Complex SW</h2>
      </div>

      <div class="benefits-path">
        <article class="benefit-card">
          <span>01</span>
          <h3>Поддерживает хрящи</h3>
          <p>Глюкозамин и хондроитин входят в основу структурной поддержки суставов.</p>
        </article>
        <article class="benefit-card">
          <span>02</span>
          <h3>Помогает связкам</h3>
          <p>Коллаген участвует в поддержании прочности соединительных тканей.</p>
        </article>
        <article class="benefit-card">
          <span>03</span>
          <h3>Снижает дискомфорт</h3>
          <p>MSM и витамины помогают сохранять привычный ритм активности.</p>
        </article>
        <article class="benefit-card">
          <span>04</span>
          <h3>Удобен каждый день</h3>
          <p>Одна порция в день без сложной схемы приема и лишних действий.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="showcase section">
    <div class="container showcase-grid">
      <div class="section-copy">
        <p class="eyebrow eyebrow-blue">Комплексный подход</p>
        <h2>Все ключевые компоненты в одной формуле</h2>
        <p>
          Вместо нескольких отдельных добавок — один продукт, который объединяет базовые вещества
          для ежедневной поддержки суставов.
        </p>
      </div>

      <picture class="product-stage">
        <source srcset="<?= SITE_TEMPLATE_PATH ?>/assets/images/product-set.webp" type="image/webp" />
        <img
          src="<?= SITE_TEMPLATE_PATH ?>/assets/images/product-set.png"
          alt="Банка продукта, стакан воды и мерная ложка"
          loading="lazy"
        />
      </picture>
    </div>
  </section>

  <section class="composition section" id="composition">
    <div class="container composition-grid">
      <picture class="media-card scoop-card">
        <source srcset="<?= SITE_TEMPLATE_PATH ?>/assets/images/scoop.webp" type="image/webp" />
        <img src="<?= SITE_TEMPLATE_PATH ?>/assets/images/scoop.png" alt="Мерная ложка с порошком" loading="lazy" />
      </picture>

      <div class="composition-panel">
        <p class="eyebrow eyebrow-blue">Состав</p>
        <h2>Активные компоненты</h2>
        <div class="tabs" role="tablist" aria-label="Компоненты формулы">
          <button class="tab is-active" type="button" role="tab" aria-selected="true" data-tab="support">
            Основа
          </button>
          <button class="tab" type="button" role="tab" aria-selected="false" data-tab="recovery">
            Восстановление
          </button>
          <button class="tab" type="button" role="tab" aria-selected="false" data-tab="balance">
            Баланс
          </button>
        </div>

        <div class="tab-panels">
          <article class="tab-panel is-active" data-panel="support">
            <h3>Глюкозамин + хондроитин</h3>
            <p>Базовая пара для поддержки хрящевой ткани и комфортной подвижности суставов.</p>
          </article>
          <article class="tab-panel" data-panel="recovery">
            <h3>Коллаген + MSM</h3>
            <p>Компоненты, которые помогают поддерживать соединительные ткани и связки.</p>
          </article>
          <article class="tab-panel" data-panel="balance">
            <h3>Витамины C, E, Mn, Se</h3>
            <p>Дополняют формулу и помогают поддерживать антиоксидантную защиту организма.</p>
          </article>
        </div>
      </div>
    </div>
  </section>

  <section class="lifestyle">
    <picture>
      <source srcset="<?= SITE_TEMPLATE_PATH ?>/assets/images/walking-city.webp" type="image/webp" />
      <img
        src="<?= SITE_TEMPLATE_PATH ?>/assets/images/walking-city.png"
        alt="Женщина идет по городской площади"
        loading="lazy"
      />
    </picture>
    <div class="container lifestyle-copy">
      <p class="eyebrow">Для активной жизни</p>
      <h2>Двигайтесь свободнее без лишних пауз</h2>
      <p>Подходит тем, кто хочет сохранить привычную активность дома, на прогулке и в спорте.</p>
    </div>
  </section>

  <section class="usage section" id="usage">
    <div class="container usage-grid">
      <div class="section-copy">
        <p class="eyebrow eyebrow-blue">Как принимать</p>
        <h2>Простая схема на каждый день</h2>
        <ol class="steps">
          <li>Насыпьте одну мерную ложку.</li>
          <li>Растворите порошок в стакане воды.</li>
          <li>Принимайте один раз в день.</li>
        </ol>
      </div>

      <picture class="media-card product-scene-card">
        <source srcset="<?= SITE_TEMPLATE_PATH ?>/assets/images/product-scene.webp" type="image/webp" />
        <img
          src="<?= SITE_TEMPLATE_PATH ?>/assets/images/product-scene.png"
          alt="Банка продукта на зеленом фоне"
          loading="lazy"
        />
      </picture>
    </div>
  </section>

  <section class="order section" id="order">
    <div class="container order-grid">
      <div class="order-card">
        <p class="eyebrow">Complex SW</p>
        <h2>Поддержка суставов на каждый день</h2>
        <p>Оставьте заявку, и менеджер свяжется с вами для подтверждения заказа.</p>
      </div>

      <form class="order-form" novalidate>
        <label>
          Имя
          <input type="text" name="name" autocomplete="name" placeholder="Ваше имя" required />
        </label>
        <label>
          Телефон
          <input type="tel" name="phone" autocomplete="tel" placeholder="+7 (___) ___-__-__" required />
        </label>
        <button class="button" type="submit">Оставить заявку</button>
        <p class="form-status" role="status" aria-live="polite"></p>
      </form>
    </div>
  </section>

  <section class="faq section" id="faq">
    <div class="container narrow">
      <div class="section-heading">
        <p class="eyebrow eyebrow-blue">FAQ</p>
        <h2>Частые вопросы</h2>
      </div>

      <div class="accordion">
        <article class="accordion-item">
          <button type="button" aria-expanded="false">Кому подойдет продукт?</button>
          <div class="accordion-panel">
            <p>Тем, кто хочет ежедневно поддерживать суставы и сохранить комфорт движения.</p>
          </div>
        </article>
        <article class="accordion-item">
          <button type="button" aria-expanded="false">Как часто принимать?</button>
          <div class="accordion-panel">
            <p>По одной порции в день согласно инструкции на упаковке.</p>
          </div>
        </article>
        <article class="accordion-item">
          <button type="button" aria-expanded="false">Можно ли добавить страницу в Bitrix?</button>
          <div class="accordion-panel">
            <p>Да. В проекте есть готовый пример подключения через шаблон Bitrix.</p>
          </div>
        </article>
      </div>
    </div>
  </section>
</main>

<footer class="site-footer">
  <div class="container footer-row">
    <a class="brand brand-dark" href="#top">
      <span class="brand-mark"></span>
      <span>ОПТИСАЛТ</span>
    </a>
    <p>Complex SW Суставы. Тестовая посадочная страница.</p>
  </div>
</footer>
