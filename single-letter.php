<?php get_header(); ?>


<main class="l-single-letter">

  <!-- Main Visual -->
  <section class="l-main-visual">
    <div class="l-main-visual__title">
      <h1 class="l-main-visual__title-ja inview">こもれびだより</h1>
      <p class="l-main-visual__title-en inview">letter</p>
    </div>
  </section>



  <!-- カスタムパンくずリスト -->
  <div class="breadcrumb-container inview">
    <nav class="breadcrumb">
      <a href="<?php echo esc_url(home_url('/')); ?>">TOP</a>

      <span class="sep">&gt;</span>

      <a href="<?php echo esc_url(get_post_type_archive_link('letter')); ?>">
        こもれびだより
      </a>

      <span class="sep">&gt;</span>
      <br class="sp_only">
      <span class="breadcrumb-title">
        <?php the_title(); ?>
      </span>
    </nav>
  </div>



  <!-- 記事リスト -->
  <div class="l-letter__wrapper l-letter__wrapper-single">
    <div class="l-letter__wrapper-inner">
      <div class="p-letter-archive">

        <!-- 検索フォームと記事一覧 -->
        <div class="p-letter-archive__content">
          <section class="p-letter-archive__list p-letter-single__list">

            <!-- 記事本体 -->
            <article class="letter-contents">

              <?php
              /*
               * 現在の記事に紐づいている
               * letter_category タクソノミーを取得
               */
              $letter_categories = get_the_terms(
                get_the_ID(),
                'letter_category'
              );
              ?>

              <!-- 記事ヘッダー -->
              <div class="letter-contents__inner">

                <?php if ($letter_categories && !is_wp_error($letter_categories)) : ?>

                  <header class="letter-contents__letter-heading">

                    <!-- タクソノミー名 -->
                    <h2 class="letter-contents__title inview">
                      <span>
                        <img
                          src="<?php echo esc_url(get_template_directory_uri() . '/img/letter-pen.png'); ?>"
                          alt=""
                          class="letter-contents__icon"
                          loading="lazy"
                          width="16"
                          height="16">
                      </span>

                      <?php echo esc_html($letter_categories[0]->name); ?>
                    </h2>

                    <!-- 投稿日 -->
                    <time
                      class="letter-contents__date inview"
                      datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>">
                      <?php echo esc_html(get_the_date('Y')); ?>ねん<?php echo esc_html(get_the_date('n')); ?>がつ<?php echo esc_html(get_the_date('j')); ?>にち
                    </time>

                  </header>

                <?php else : ?>

                  <!-- タクソノミーが設定されていない場合 -->
                  <header class="letter-contents__letter-heading">

                    <h2 class="letter-contents__title inview">
                      <span>
                        <img
                          src="<?php echo esc_url(get_template_directory_uri() . '/img/letter-pen.png'); ?>"
                          alt=""
                          class="letter-contents__icon"
                          loading="lazy"
                          width="16"
                          height="16">
                      </span>

                      こもれびだより
                    </h2>

                    <!-- 投稿日 -->
                    <time
                      class="letter-contents__date inview"
                      datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>">
                      <?php echo esc_html(get_the_date('Y')); ?>ねん<?php echo esc_html(get_the_date('n')); ?>がつ<?php echo esc_html(get_the_date('j')); ?>にち
                    </time>

                  </header>

                <?php endif; ?>


                <!-- 記事タイトル -->
                <h3 class="letter-contents__heading inview">
                  <?php the_title(); ?>
                </h3>


                <!-- アイキャッチ -->
                <?php if (has_post_thumbnail()) : ?>

                  <?php
                  the_post_thumbnail(
                    'full',
                    array(
                      'class' => 'letter-contents__thumbnail inview'
                    )
                  );
                  ?>

                <?php else : ?>

                  <img
                    src="<?php echo esc_url(get_template_directory_uri() . '/img/no-image.webp'); ?>"
                    alt="投稿画像はありません"
                    class="letter-contents__thumbnail inview"
                    loading="lazy"
                    width="640"
                    height="320">

                <?php endif; ?>

              </div>


              <!-- ACF繰り返しフィールド -->
              <?php if (have_rows('letter_sections')) : ?>

                <?php while (have_rows('letter_sections')) : the_row(); ?>

                  <section class="letter-contents__section">

                    <?php if (get_sub_field('subtitle')) : ?>

                      <h4 class="letter-contents__section-heading inview">
                        <?php echo esc_html(get_sub_field('subtitle')); ?>
                      </h4>

                    <?php endif; ?>


                    <?php if (get_sub_field('text')) : ?>

                      <div class="letter-contents__section-text inview">
                        <?php echo wp_kses_post(get_sub_field('text')); ?>
                      </div>

                    <?php endif; ?>

                  </section>

                <?php endwhile; ?>

              <?php endif; ?>


              <!-- 戻るボタン -->
              <div class="single__back-btn-wrap">

                <div class="single__back-btn inview">

                  <a
                    href="<?php echo esc_url(get_post_type_archive_link('letter')); ?>"
                    class="single__back-linkbtn c-button letter-single-back-btn">
                    こもれびだより一覧へ
                  </a>

                </div>

              </div>

            </article>

          </section>
        </div>


        <!-- サイドバー -->
        <aside class="p-letter-archive__sidebar p-letter-single__sidebar">

          <h4
            class="p-letter-archive__sidebar-title inview"
            id="letter-cat">
            アーカイブ
          </h4>


          <?php
          /*
           * こもれびだよりの投稿日をすべて取得
           */
          $letter_dates = get_posts(
            array(
              'post_type'      => 'letter',
              'posts_per_page' => -1,
              'post_status'    => 'publish',
              'orderby'        => 'date',
              'order'          => 'DESC',
              'fields'         => 'ids',
            )
          );


          $archives = array();


          if (!empty($letter_dates)) :

            foreach ($letter_dates as $letter_id) :

              $year  = get_the_date('Y', $letter_id);
              $month = get_the_date('n', $letter_id);


              if (!isset($archives[$year])) {
                $archives[$year] = array();
              }


              if (!in_array($month, $archives[$year])) {
                $archives[$year][] = $month;
              }

            endforeach;


            krsort($archives);


            foreach ($archives as $year => $months) :

              rsort($months);
          ?>

              <h5 class="p-letter-archive__archive-year inview">
                <?php echo esc_html($year); ?>ねん
              </h5>


              <ul class="p-letter-archive__archive-list">

                <?php foreach ($months as $month) : ?>

                  <?php
                  $is_active =
                    isset($_GET['letter_year'], $_GET['letter_month']) &&
                    (int) $_GET['letter_year'] === (int) $year &&
                    (int) $_GET['letter_month'] === (int) $month;
                  ?>


                  <li
                    class="p-letter-archive__archive-item inview<?php echo $is_active ? ' is-active' : ''; ?>">

                    <a

                      href="<?php echo esc_url(
                              add_query_arg(
                                array(
                                  'letter_year'  => $year,
                                  'letter_month' => $month,
                                ),
                                get_post_type_archive_link('letter')
                              )
                            ); ?>">

                      <?php echo esc_html($month); ?>がつ

                    </a>

                  </li>

                <?php endforeach; ?>

              </ul>

            <?php
            endforeach;

          else :
            ?>

            <p class="p-letter-archive__no-archive">
              アーカイブはありません。
            </p>

          <?php endif; ?>

        </aside>

      </div>
    </div>
  </div>

</main>


<?php get_footer(); ?>