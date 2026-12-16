<?php get_header(); ?>

<main class="l-single-introduction">

  <!-- Main Visual -->
  <section class="l-main-visual">
    <div class="l-main-visual__title">
      <h1 class="l-main-visual__title-ja inview">桜のこもれびキッズランド</h1>
      <p class="l-main-visual__title-ja-sm inview">許可保育所&nbsp;<?php the_title(); ?></p>
    </div>
  </section>


  <!-- カスタムパンくずリスト -->
  <div class="breadcrumb-container inview">
    <nav class="breadcrumb">
      <a href="<?php echo esc_url(home_url('/')); ?>">TOP</a>
      <span class="sep">&gt;</span>
      <a href="<?php echo esc_url(home_url('/introduction')); ?>">各園のご紹介</a>
      <span class="sep">&gt;</span>
      <span><?php the_title(); ?></span>
    </nav>
  </div>



  <!-- 紹介文セクション -->
  <section class="l-introduction-single">
    <div class="l-introduction-single__inner">

      <!-- アイキャッチ -->
      <?php if (has_post_thumbnail()) : ?>
        <?php the_post_thumbnail('full', array(
          'class'   => 'p-introduction-single__thumbnail',
          'alt'     => get_the_title(),
          'loading' => 'lazy'
        )); ?>
      <?php else : ?>
        <img
          src="<?php echo get_template_directory_uri(); ?>/img/no-image.webp"
          alt=""
          class="p-introduction-single__thumbnail"
          loading="lazy"
          data-aos="fade-up"
          width="800" height="450">
      <?php endif; ?>


      <!-- 紹介文 -->
      <div class="p-introduction-single__content">
        <?php if (get_field('introduction_title')) : ?>
          <h2 class="p-introduction-single__title inview">
            <?php the_field('introduction_title'); ?>
          </h2>
        <?php endif; ?>

        <?php
        $introduction_text = get_field('introduction_text');

        if ($introduction_text) :
          $paragraphs = preg_split('/\r\n|\r|\n/', trim($introduction_text));
        ?>

          <div class="p-introduction-single__text inview">
            <?php foreach ($paragraphs as $paragraph) : ?>
              <?php if (trim($paragraph) !== '') : ?>
                <p><?php echo esc_html(trim($paragraph)); ?></p>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>

        <?php endif; ?>
      </div>

    </div>
  </section>


  <!-- 園の様子 -->
  <section class="p-introduction-single-gallery">

    <!-- アイコン -->
    <div class="p-introduction-single__icon-wrap">
      <img
        src="<?php echo get_template_directory_uri(); ?>/img/svg/camera.svg"
        alt=""
        class="p-introduction-single__icon"
        loading="lazy"
        data-aos="fade-up"
        width="72"
        height="72">
    </div>

    <!-- セクションタイトル -->
    <div class="p-introduction-single-gallery__heading">
      <h2 class="p-introduction-single-gallery__title inview">園の様子</h2>
      <p class="p-introduction-single-gallery__subtitle inview">inside</p>
    </div>

    <!-- 無限ループ表示エリア -->
    <div class="p-introduction-single-gallery__gallery">
      <div class="p-introduction-single-gallery__track">

        <?php
        // 各園ごとの登録画像
        $introduction_gallery = get_field('introduction_gallery');

        if ($introduction_gallery) :
          foreach ($introduction_gallery as $image) :
        ?>
            <img
              src="<?php echo esc_url($image['url']); ?>"
              alt="<?php echo esc_attr($image['alt']); ?>"
              loading="lazy"
              data-aos="fade-up"
              width="<?php echo esc_attr($image['width']); ?>"
              height="<?php echo esc_attr($image['height']); ?>">
        <?php
          endforeach;
        endif;
        ?>

      </div>
    </div>
  </section>


  <!-- 園長からのメッセージ -->
  <section class="p-introduction-single-message">
    <div class="p-introduction-single-message__inner">

      <!-- アイコン -->
      <div class="p-introduction-single-message__icon-wrap inview">
        <img
          src="<?php echo get_template_directory_uri(); ?>/img/svg/mail-open.svg"
          alt="アイコン"
          class="p-introduction-single__icon"
          loading="lazy"
          width="72" height="72">
      </div>

      <!-- セクションタイトル -->
      <div class="p-introduction-single-message__heading">
        <h2 class="p-introduction-single-message__title inview">園長からのメッセージ</h2>
        <p class="p-introduction-single-message__subtitle inview">message</p>
      </div>

      <div class="p-introduction-single-message__content">

        <!-- 園長の写真ACF -->
        <?php
        $principal_image = get_field('introduction_principal_image');

        if (is_array($principal_image)) {
          $principal_image_url = $principal_image['url'];
          $principal_image_width = $principal_image['width'];
          $principal_image_height = $principal_image['height'];
        } else {
          $principal_image_url = get_template_directory_uri() . '/img/staff/introduction-message.webp';
          $principal_image_path = get_template_directory() . '/img/staff/introduction-message.webp';
          $principal_image_size = getimagesize($principal_image_path);
          $principal_image_width = $principal_image_size[0];
          $principal_image_height = $principal_image_size[1];
        }
        ?>

        <div class="p-introduction-single-message__img">
          <img
            src="<?php echo esc_url($principal_image_url); ?>"
            alt="<?php echo esc_attr(get_the_title()); ?> 園長"
            class="p-introduction-single-message__text-img inview"
            loading="lazy"
            width="<?php echo esc_attr($principal_image_width); ?>"
            height="<?php echo esc_attr($principal_image_height); ?>">
        </div>

        <!-- 園長からのメッセージACF -->
        <?php if (get_field('introduction_message')) : ?>
          <p class="p-introduction-single-message__text inview">
            <?php the_field('introduction_message'); ?>
          </p>
        <?php endif; ?>

      </div>
    </div>
  </section>


  <!-- 園の概要セクションAbout Nursery -->
  <section class="p-introduction-single-overview">
    <div class="p-introduction-single-overview__inner">

      <!-- アイコン -->
      <div class="p-introduction-single-message__icon-wrap about-Nursery-heading inview">
        <img
          src="<?php echo get_template_directory_uri(); ?>/img/svg/bell.svg"
          alt="アイコン"
          class="p-introduction-single__icon"
          loading="lazy"
          width="72" height="72">
      </div>

      <!-- セクションタイトル -->
      <div class="p-introduction-about-nursery__heading">
        <h2 class="p-introduction-about-nursery__title inview">園の概要</h2>
        <p class="p-introduction-about-nursery__subtitle inview">about nursery</p>
      </div>

      <!-- 園の概要の表 -->
      <div class="introduction-single-message-table">
        <?php
        // ------------------------------------------------------------
        // ACFフィールド
        // 新規記事では、ACFに入力された値のみを表示
        // ------------------------------------------------------------

        $overview_address = get_field('overview_address');
        $overview_tel     = get_field('overview_tel');
        $overview_fax     = get_field('overview_fax');
        $overview_target  = get_field('overview_target');
        $overview_admission = get_field('overview_admission');
        $overview_week_note = get_field('overview_week_note');

        // 開園日
        $week_fallback = [
          ['day_label' => '月', 'is_open' => true],
          ['day_label' => '火', 'is_open' => true],
          ['day_label' => '水', 'is_open' => true],
          ['day_label' => '木', 'is_open' => true],
          ['day_label' => '金', 'is_open' => true],
          ['day_label' => '土', 'is_open' => true],
          ['day_label' => '日', 'is_open' => false],
        ];

        // 保育時間
        $hours_standard_time   = get_field('overview_hours_standard_time');
        $hours_standard_extend = get_field('overview_hours_standard_extend');
        $hours_short_time      = get_field('overview_hours_short_time');
        $hours_short_extend    = get_field('overview_hours_short_extend');

        // 定員
        $overview_capacity_total = get_field('overview_capacity_total');

        $capacity_fallback = [
          ['age_label' => '1歳児', 'count' => '18名'],
          ['age_label' => '2歳児', 'count' => '18名'],
          ['age_label' => '3歳児', 'count' => '5名'],
          ['age_label' => '4歳児', 'count' => '5名'],
          ['age_label' => '5歳児', 'count' => '5名'],
        ];

        $overview_capacity_note = get_field('overview_capacity_note');

        // 職員
        $overview_staff_total = get_field('overview_staff_total');

        $staff_fallback = [
          ['role_label' => '園長',   'count' => '1名'],
          ['role_label' => '保育士', 'count' => '8名'],
          ['role_label' => '調理師', 'count' => '2名'],
          ['role_label' => '看護師', 'count' => '1名'],
          ['role_label' => '事務員', 'count' => '1名'],
        ];

        $overview_staff_note = get_field('overview_staff_note');
        ?>

        <dl class="p-introduction-single-overview__list">

          <div class="p-introduction-single-overview__row">
            <dt class="p-introduction-single-overview__term inview">所在地</dt>

            <dd class="p-introduction-single-overview__desc inview">
              <address class="p-introduction-single-overview__address">
                <?php echo esc_html($overview_address); ?>
              </address>
            </dd>
          </div>


          <div class="p-introduction-single-overview__row">
            <dt class="p-introduction-single-overview__term inview">TEL / FAX</dt>

            <dd class="p-introduction-single-overview__desc inview">

              <a
                href="tel:<?php echo esc_attr(preg_replace('/[^0-9]/', '', $overview_tel)); ?>"
                class="tel-link">
                <?php echo esc_html($overview_tel); ?>
              </a>

              <span> / </span>

              <?php echo esc_html($overview_fax); ?>

            </dd>
          </div>


          <div class="p-introduction-single-overview__row">
            <dt class="p-introduction-single-overview__term inview">対象</dt>

            <dd class="p-introduction-single-overview__desc inview">
              <?php echo wp_kses_post($overview_target); ?>
            </dd>
          </div>


          <div class="p-introduction-single-overview__row">
            <dt class="p-introduction-single-overview__term inview">入園日</dt>

            <dd class="p-introduction-single-overview__desc inview p-introduction-single-overview__desc-lh">
              <?php echo wp_kses_post($overview_admission); ?>
            </dd>
          </div>


          <div class="p-introduction-single-overview__row">
            <dt class="p-introduction-single-overview__term inview">開園日</dt>

            <dd class="p-introduction-single-overview__desc inview p-introduction-single-overview__desc-day">

              <table class="p-introduction-single-overview__table p-introduction-single-overview__table--week">

                <thead class="week-schedule">
                  <tr>

                    <?php if (have_rows('overview_week_schedule')) : ?>

                      <?php while (have_rows('overview_week_schedule')) : the_row(); ?>

                        <th scope="col">
                          <?php echo esc_html(get_sub_field('day_label')); ?>
                        </th>

                      <?php endwhile; ?>

                    <?php else : ?>

                      <?php foreach ($week_fallback as $day) : ?>

                        <th scope="col">
                          <?php echo esc_html($day['day_label']); ?>
                        </th>

                      <?php endforeach; ?>

                    <?php endif; ?>

                  </tr>
                </thead>


                <tbody>
                  <tr>

                    <?php if (have_rows('overview_week_schedule')) : ?>

                      <?php while (have_rows('overview_week_schedule')) : the_row(); ?>

                        <td>
                          <?php echo get_sub_field('is_open') ? '○' : 'ー'; ?>
                        </td>

                      <?php endwhile; ?>

                    <?php else : ?>

                      <?php foreach ($week_fallback as $day) : ?>

                        <td>
                          <?php echo $day['is_open'] ? '○' : 'ー'; ?>
                        </td>

                      <?php endforeach; ?>

                    <?php endif; ?>

                  </tr>
                </tbody>

              </table>

              <p class="p-introduction-single-overview__note">
                <?php echo esc_html($overview_week_note); ?>
              </p>

            </dd>
          </div>


          <div class="p-introduction-single-overview__row">
            <dt class="p-introduction-single-overview__term inview">保育時間</dt>

            <dd class="p-introduction-single-overview__desc inview">

              <h3 class="p-introduction-single-overview__sub-title inview">
                保育標準時間認定の方
              </h3>

              <table class="p-introduction-single-overview__table p-introduction-single-overview__table--time">

                <tbody>

                  <tr>
                    <th scope="row">保育標準時間</th>
                    <td><?php echo esc_html($hours_standard_time); ?></td>
                  </tr>

                  <tr>
                    <th scope="row">延長保育</th>
                    <td><?php echo esc_html($hours_standard_extend); ?></td>
                  </tr>

                </tbody>

              </table>


              <h3 class="p-introduction-single-overview__sub-title">
                保育短時間認定の方
              </h3>

              <table class="p-introduction-single-overview__table p-introduction-single-overview__table--time">

                <tbody>

                  <tr>
                    <th scope="row">保育標準時間</th>
                    <td><?php echo esc_html($hours_short_time); ?></td>
                  </tr>

                  <tr>
                    <th scope="row">延長保育</th>
                    <td><?php echo wp_kses_post($hours_short_extend); ?></td>
                  </tr>

                </tbody>

              </table>

            </dd>
          </div>


          <div class="p-introduction-single-overview__row">
            <dt class="p-introduction-single-overview__term inview">定員</dt>

            <dd class="p-introduction-single-overview__desc inview">

              <div class="p-introduction-single-overview__capacity">

                <div class="p-introduction-single-overview__badge-wrap">

                  <span class="p-introduction-single-overview__badge">
                    定員<br>
                    <?php echo esc_html($overview_capacity_total); ?>
                  </span>

                </div>


                <table class="p-introduction-single-overview__table p-introduction-single-overview__table--census">

                  <thead>
                    <tr>

                      <?php if (have_rows('overview_capacity')) : ?>

                        <?php while (have_rows('overview_capacity')) : the_row(); ?>

                          <th scope="col">
                            <?php echo esc_html(get_sub_field('age_label')); ?>
                          </th>

                        <?php endwhile; ?>

                      <?php else : ?>

                        <?php foreach ($capacity_fallback as $row) : ?>

                          <th scope="col">
                            <?php echo esc_html($row['age_label']); ?>
                          </th>

                        <?php endforeach; ?>

                      <?php endif; ?>

                    </tr>
                  </thead>


                  <tbody>
                    <tr>

                      <?php if (have_rows('overview_capacity')) : ?>

                        <?php while (have_rows('overview_capacity')) : the_row(); ?>

                          <td>
                            <?php echo esc_html(get_sub_field('count')); ?>
                          </td>

                        <?php endwhile; ?>

                      <?php else : ?>

                        <?php foreach ($capacity_fallback as $row) : ?>

                          <td>
                            <?php echo esc_html($row['count']); ?>
                          </td>

                        <?php endforeach; ?>

                      <?php endif; ?>

                    </tr>
                  </tbody>

                </table>

              </div>


              <p class="p-introduction-single-overview__note">
                <?php echo esc_html($overview_capacity_note); ?>
              </p>

            </dd>
          </div>


          <div class="p-introduction-single-overview__row">
            <dt class="p-introduction-single-overview__term inview">職員</dt>

            <dd class="p-introduction-single-overview__desc inview">

              <div class="p-introduction-single-overview__capacity">

                <div class="p-introduction-single-overview__badge-wrap">

                  <span class="p-introduction-single-overview__badge">
                    職員<br>
                    <?php echo esc_html($overview_staff_total); ?>
                  </span>

                </div>


                <table class="p-introduction-single-overview__table p-introduction-single-overview__table--census">

                  <thead>
                    <tr>

                      <?php if (have_rows('overview_staff')) : ?>

                        <?php while (have_rows('overview_staff')) : the_row(); ?>

                          <th scope="col">
                            <?php echo esc_html(get_sub_field('role_label')); ?>
                          </th>

                        <?php endwhile; ?>

                      <?php else : ?>

                        <?php foreach ($staff_fallback as $row) : ?>

                          <th scope="col">
                            <?php echo esc_html($row['role_label']); ?>
                          </th>

                        <?php endforeach; ?>

                      <?php endif; ?>

                    </tr>
                  </thead>


                  <tbody>
                    <tr>

                      <?php if (have_rows('overview_staff')) : ?>

                        <?php while (have_rows('overview_staff')) : the_row(); ?>

                          <td>
                            <?php echo esc_html(get_sub_field('count')); ?>
                          </td>

                        <?php endwhile; ?>

                      <?php else : ?>

                        <?php foreach ($staff_fallback as $row) : ?>

                          <td>
                            <?php echo esc_html($row['count']); ?>
                          </td>

                        <?php endforeach; ?>

                      <?php endif; ?>

                    </tr>
                  </tbody>

                </table>

              </div>


              <p class="p-introduction-single-overview__note-staff">
                <?php echo wp_kses_post($overview_staff_note); ?>
              </p>

            </dd>
          </div>

        </dl>

      </div>
    </div>
  </section>


  <!-- こもれびだよりセクション -->
  <section class="p-introduction-single-letter">

    <div class="p-introduction-single-letter__inner">

      <!-- アイコン -->
      <div class="p-introduction-single-letter__icon-wrap">
        <img
          src="<?php echo get_template_directory_uri(); ?>/img/svg/letter.svg"
          alt=""
          class="p-introduction-single-letter__icon"
          loading="lazy"
          data-aos="fade-up"
          width="72" height="72">
      </div>


      <!-- セクションタイトル -->
      <div class="p-introduction-single-letter__heading">
        <h2 class="p-introduction-single-letter__title inview">
          こもれびだより
        </h2>

        <p class="p-introduction-single-letter__subtitle inview">
          letter
        </p>
      </div>


      <!-- サブクエリ表示エリア -->
      <div class="p-introduction-single-letter__content">

        <ul class="p-introduction-single-letter__list">

          <?php

          // 最新の「こもれびだより」を3件取得
          $args = array(
            'post_type'      => 'letter',
            'posts_per_page' => 3,
            'orderby'        => 'date',
            'order'          => 'DESC',
          );

          $letter_query = new WP_Query($args);

          if ($letter_query->have_posts()) :

            while ($letter_query->have_posts()) :

              $letter_query->the_post();

          ?>

              <li class="p-introduction-single-letter__item inview">

                <a
                  href="<?php the_permalink(); ?>"
                  class="p-introduction-single-letter__card">

                  <?php if (has_post_thumbnail()) : ?>

                    <?php the_post_thumbnail('large', array(
                      'class' => 'p-introduction-single-letter__image',
                      'alt'   => get_the_title()
                    )); ?>

                  <?php else : ?>

                    <img
                      src="<?php echo esc_url(get_template_directory_uri() . '/img/no-image.webp'); ?>"
                      alt=""
                      class="p-introduction-single-letter__image"
                      loading="lazy"
                      width="640"
                      height="320">

                  <?php endif; ?>


                  <div class="p-introduction-single-letter__card-wrap">

                    <!-- <h3 class="p-introduction-single-letter__card-title">
                      <?php the_title(); ?>
                    </h3> -->

                    <?php
                    $school_terms = get_the_terms(get_the_ID(), 'letter_school');

                    if ($school_terms && !is_wp_error($school_terms)) :
                    ?>
                      <p class="p-introduction-single-letter__card-school">
                        <?php echo esc_html($school_terms[0]->name); ?>からのおたより
                      </p>
                    <?php endif; ?>

                    <h3 class="p-introduction-single-letter__card-title">
                      <?php the_title(); ?>
                    </h3>

                    <time
                      class="p-introduction-single-letter__date"
                      datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>">
                      <?php echo get_the_date('Y'); ?>ねん<?php echo get_the_date('n'); ?>がつ<?php echo get_the_date('j'); ?>にち
                    </time>

                  </div>

                </a>

              </li>

          <?php

            endwhile;

          endif;

          wp_reset_postdata();

          ?>

        </ul>


        <!-- リンクボタン -->
        <div class="p-introduction-single-letter__link-wrap inview">

          <a
            href="<?php echo esc_url(get_post_type_archive_link('letter')); ?>"
            class="p-introduction-single-letter__link c-button">
            もっと見る
          </a>

        </div>

      </div>
    </div>
  </section>


  <!-- お問い合わせセクション -->
  <section class="p-contact">

    <div class="p-contact__inner">

      <div class="p-contact__inner-wrap">

        <!-- アイコン -->
        <div class="p-contact__icon-wrap inview">
          <img
            src="<?php echo get_template_directory_uri(); ?>/img/svg/contact.svg"
            alt=""
            class="p-contact__icon"
            loading="lazy"
            width="72" height="72">
        </div>


        <!-- セクションタイトル -->
        <div class="p-contact__heading">

          <h2 class="p-contact__title inview">
            お問い合わせ
          </h2>

          <p class="p-contact__subtitle inview">
            contact
          </p>

        </div>


        <!-- 説明文 -->
        <p class="p-contact__text inview">
          入園のお申込み、<br class="sp_only">見学のご相談はこちらから！
        </p>


        <!-- リンクボタン -->
        <div class="p-contact__link-wrap inview">
          <a
            href="<?php echo esc_url(home_url('/contact')); ?>"
            class="p-contact__link p-contact__link-info c-button">
            お問い合わせ
          </a>
        </div>

      </div>

    </div>

  </section>

</main>

<?php get_footer(); ?>