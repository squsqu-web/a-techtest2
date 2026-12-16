<?php get_header(); ?>

<!-- Main Visual -->
<section class="l-main-visual">
  <div class="l-main-visual__title">
    <h1 class="l-main-visual__title-ja inview">各園のご紹介</h1>
    <p class="l-main-visual__title-en inview">introduction</p>
  </div>
</section>


<!-- カスタムパンくずリスト -->
<div class="breadcrumb-container inview">
  <nav class="breadcrumb">
    <a href="<?php echo esc_url(home_url('/')); ?>">TOP</a>
    <span class="sep">&gt;</span>
    <span>各園のご紹介</span>
    <span class="sep">&gt;</span>
    <span>園の種類から探す</span>
  </nav>
</div>



<!-- メインコンテンツセクション -->
<div class="contents-overlap-wrapper">

  <div class="p-introduction__icon-wrap p-page-introduction__icon">
    <img
      src="<?php echo get_template_directory_uri(); ?>/img/svg/introduction-tree.svg"
      alt=""
      class="p-introduction__icon inview"
      loading="lazy"
      width="64" height="64">
  </div>

  <div class="l-introduction__inner">
    <section class="p-introduction-sec">
      <div class="p-introduction-tab inview">
        <button
          type="button"
          class="p-introduction-tab__button is-active-introduction"
          data-tab="type">
          園の種類<br><span>から探す</span>
        </button>

        <button
          type="button"
          class="p-introduction-tab__button"
          data-tab="area">
          都道府県<br><span>から探す</span>
        </button>
      </div>

      <div class="l-introduction__contents-wrap inview">
        <div class="p-introduction-filter is-active-introduction" data-panel="type">
          <?php




          $terms = get_terms(array(
            'taxonomy'   => 'introduction_type',
            'hide_empty' => true,
            'include'    => array(18, 17, 16),
            'orderby'    => 'include',
          ));



          // $terms = get_terms(array(
          //   'taxonomy'   => 'introduction_type',
          //   'hide_empty' => true,
          // ));




          if (!empty($terms) && !is_wp_error($terms)) :
            foreach ($terms as $term) :
          ?>
              <a href="<?php echo esc_url(get_term_link($term)); ?>"
                class="p-introduction-filter__button">
                <?php echo esc_html($term->name); ?>
              </a>
          <?php endforeach;
          endif; ?>
        </div>

        <!-- 都道府県 -->
        <div class="p-introduction-filter" data-panel="area">

          <?php
          $terms = get_terms(array(
            'taxonomy' => 'introduction_area',
            'hide_empty' => true,
          ));
          if (!empty($terms) && !is_wp_error($terms)) :
            foreach ($terms as $term) :
          ?>
              <a href="<?php echo esc_url(get_term_link($term)); ?>"
                class="p-introduction-filter__button">
                <?php echo esc_html($term->name); ?>
              </a>
          <?php
            endforeach;
          endif;
          ?>
        </div>


        <!-- 園一覧 -->
        <?php if (have_posts()) : ?>
          <div class="p-introduction-list">
            <?php while (have_posts()) : the_post(); ?>

              <?php
              $terms = get_the_terms(get_the_ID(), 'introduction_type');
              $type_class = '';

              if ($terms && !is_wp_error($terms)) {
                $type_class = ' p-introduction-list__item--' . $terms[0]->slug;
              }
              ?>

              <article
                class="p-introduction-list__item<?php echo esc_attr($type_class); ?>"
                data-aos="fade-up">
                <a
                  class="p-introduction-card u-hover-lift"
                  href="<?php the_permalink(); ?>">

                  <div class="p-introduction-card__thumbnail">
                    <?php if (has_post_thumbnail()) : ?>
                      <?php the_post_thumbnail('large', array(
                        'class'   => 'p-introduction-card__image',
                        'alt'     => get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true),
                        'loading' => 'lazy'
                      )); ?>
                    <?php else : ?>
                      <img
                        src="<?php echo esc_url(get_template_directory_uri() . '/img/no-image.webp'); ?>"
                        alt="<?php echo esc_attr(get_the_title()); ?>"
                        loading="lazy"
                        width="640"
                        height="320">
                    <?php endif; ?>
                  </div>

                  <div class="p-introduction-card__wrap">
                    <div class="p-introduction-card__type">
                      <?php $terms = get_the_terms(get_the_ID(), 'introduction_type');
                      if ($terms && !is_wp_error($terms)):
                      ?>
                        <span>
                          <?php echo esc_html($terms[0]->name); ?>
                        </span>
                      <?php endif; ?>
                    </div>

                    <div class="p-introduction-card__area">
                      <?php $terms = get_the_terms(get_the_ID(), 'introduction_area');
                      if ($terms && !is_wp_error($terms)):
                      ?>
                        <span>
                          <?php echo esc_html($terms[0]->name); ?>
                        </span>
                      <?php endif; ?>
                    </div>
                  </div>
                  <h2 class="p-introduction-card__title inview"><?php the_title(); ?></h2>
                </a>
              </article>
            <?php endwhile; ?>
          </div>
        <?php else : ?>
          <p class="c-no-post" data-aos="fade-up">投稿が見つかりませんでした。</p>
        <?php endif; ?>


        <!-- ページネーション -->
        <div class="c-pagination introduction-pagination js-stagger" id="introduction-pagi" data-aos="fade-up">
          <?php the_posts_pagination(array(
            'mid_size'  => 2,
            'prev_text' => '<i class="fa-solid fa-chevron-left boby-fa introduction-arrow"></i>',
            'next_text' => '<i class="fa-solid fa-chevron-right boby-fa introduction-arrow"></i>',
          )); ?>
        </div>
      </div>
    </section>

  </div>
</div>

<!-- 採用情報セクション -->
<section class="p-recruit">
  <div class="p-recruit__inner">
    <div class="p-recruit__inner-wrap p-recruit-introduction__inner-wrap">
      <div class="p-recruit__icon-wrap inview">
        <img
          src="<?php echo get_template_directory_uri(); ?>/img/svg/recruit.svg"
          alt=""
          class="p-recruit__icon"
          loading="lazy"
          width="72" height="72">
      </div>

      <div class="p-recruit__heading">
        <h2 class="p-recruit__title inview">採用情報</h2>
        <p class="p-recruit__subtitle inview">recruit</p>
      </div>

      <p class="p-recruit__text inview">桜のこもれびキッズランドで働いてみませんか？</p>

      <!-- リンクボタン -->
      <div class="p-recruit__link-wrap inview">
        <a href="<?php echo esc_url(home_url('/recruit')); ?>" class="p-recruit__link-info c-button">採用情報</a>
        <a href="<?php echo home_url('/recruit#recruit-entry'); ?>" class="p-recruit__link-entry c-button">エントリー</a>
      </div>
    </div>

  </div>
</section>
<?php get_footer(); ?>