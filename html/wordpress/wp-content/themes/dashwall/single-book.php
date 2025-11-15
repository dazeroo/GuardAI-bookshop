<?php
/** single-book.php — Book(책) 단일 페이지 독립 템플릿
 *  - 테마 히어로/메타 배너 없이, 우리가 정의한 레이아웃만 출력
 *  - 상단 뒤로가기 버튼
 *  - 리뷰 섹션(이름+내용, 날짜/좋아요 없음) + 댓글 입력 폼
 */
defined('ABSPATH') || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
  <style>
    :root{
      --bg:#f6f7fb; --card:#fff; --muted:#6b7280; --shadow:0 6px 20px rgba(0,0,0,.08);
    }
    body.single-book-standalone{background:var(--bg);}
    .single-book-wrap{max-width:1100px;margin:0 auto;padding:24px;}
    .book-back{display:inline-block;margin-bottom:12px;padding:6px 10px;border-radius:10px;background:#fff;
      box-shadow:0 4px 12px rgba(0,0,0,.08);color:#111;text-decoration:none;font-weight:600}
    .book-back:hover{transform:translateY(-1px);box-shadow:0 8px 18px rgba(0,0,0,.12)}
    .single-book__title{font-size:28px;font-weight:800;margin:0 0 6px}
    .single-book__meta{color:var(--muted);margin-bottom:14px}
    .single-book__grid{display:grid;grid-template-columns:360px 1fr;gap:28px;align-items:start}
    .single-book__cover{background:var(--card);padding:10px;border-radius:16px;box-shadow:var(--shadow)}
    .single-book__img{width:100%;height:auto;display:block;border-radius:12px}
    .single-book__content{background:var(--card);padding:16px 18px;border-radius:16px;box-shadow:var(--shadow)}
    @media (max-width:900px){.single-book__grid{grid-template-columns:1fr}}

    /* 리뷰 섹션 */
    .book-reviews{margin-top:28px}
    .book-reviews__title{font-size:18px;font-weight:800;margin:0 0 12px;display:flex;align-items:center;gap:8px}
    .book-reviews__title::before{content:"🗨";}
    .text-muted{color:var(--muted)}
    .bs-review{display:flex;gap:12px;background:#fff;border-radius:14px;padding:14px 16px;
      box-shadow:var(--shadow);margin-bottom:12px}
    .bs-review__avatar{flex:0 0 36px;height:36px;display:flex;align-items:center;justify-content:center;
      background:#eef2f7;color:#111;border-radius:50%;font-weight:700}
    .bs-review__name{font-weight:700}
    .bs-review__content{line-height:1.6;color:#1f2937;margin-top:4px}

    /* 혹시 테마 기본 요소가 출력되면 숨김(세이프가드) */
    .entry-header,.page-header,.single-header,.hero,.featured,.post-thumbnail,
    .cat-links,.byline,.entry-meta,.meta,.posted-on,.author,.entry-title{display:none!important}
  </style>
</head>
<body <?php body_class('single-book-standalone'); ?>>

<main id="primary" class="site-main single-book-wrap">

  <!-- 뒤로가기 -->
  <a class="book-back" href="javascript:history.back()" aria-label="뒤로가기">← 뒤로가기</a>

  <?php while ( have_posts() ) : the_post(); ?>
    <?php
      // 저자 메타(author) → 없으면 글쓴이
      $author = get_post_meta(get_the_ID(), 'author', true);
      if(empty($author)) $author = get_the_author();

      // 표지 이미지
      $cover = get_the_post_thumbnail(get_the_ID(),'large',[
        'class'=>'single-book__img','loading'=>'lazy','alt'=>esc_attr(get_the_title())
      ]);

      // 리뷰 렌더 콜백(심플) — 템플릿 안에서 한 번만 정의
      if ( ! function_exists('bs_render_review_simple') ){
        function bs_render_review_simple( $comment, $args, $depth ){
          $cid  = $comment->comment_ID;
          $name = get_comment_author( $cid );
          ?>
          <div id="comment-<?php echo esc_attr($cid); ?>" <?php comment_class('bs-review'); ?>>
            <div class="bs-review__avatar"><?php echo esc_html(mb_substr($name,0,1)); ?></div>
            <div class="bs-review__body">
              <div class="bs-review__name"><?php echo esc_html($name); ?></div>
              <div class="bs-review__content"><?php comment_text(); ?></div>
            </div>
          </div>
          <?php
        }
      }
    ?>

    <article <?php post_class('single-book'); ?>>
      <header class="single-book__header">
        <h1 class="single-book__title"><?php echo esc_html(get_the_title()); ?></h1>
        <?php if($author): ?><div class="single-book__meta">저자: <strong><?php echo esc_html($author); ?></strong></div><?php endif; ?>
      </header>

      <div class="single-book__grid">
        <?php if($cover): ?><div class="single-book__cover"><?php echo $cover; ?></div><?php endif; ?>
        <div class="single-book__content entry-content">
          <?php the_content(); ?>
        </div>
      </div>

      <!-- 리뷰 섹션 -->
      <section class="book-reviews" id="reviews">
        <h2 class="book-reviews__title">독자 리뷰 (<span><?php echo get_comments_number(); ?></span>)</h2>

        <?php
          // 승인된 댓글만
          $comments = get_comments([
            'post_id' => get_the_ID(),
            'status'  => 'approve',
            'type'    => 'comment',
          ]);

          if ( $comments ) {
            wp_list_comments([
              'style'       => 'div',
              'avatar_size' => 0,
              'callback'    => 'bs_render_review_simple', // 날짜/좋아요 없는 심플 카드
              'type'        => 'comment',
            ], $comments);
          } else {
            echo '<p class="text-muted">아직 리뷰가 없어요. 첫 리뷰를 남겨주세요!</p>';
          }

          // 작성 폼(항상 출력, 로그인/정책은 WP가 자동 처리)
          comment_form([
            'title_reply'          => '리뷰 남기기',
            'label_submit'         => '리뷰 등록',
            'comment_notes_before' => '',
            'comment_field'        =>
              '<p class="comment-form-comment">
                 <label for="comment">리뷰 내용</label>
                 <textarea id="comment" name="comment" cols="45" rows="5" required></textarea>
               </p>',
          ]);
        ?>
      </section>
    </article>
  <?php endwhile; ?>
</main>

<?php wp_footer(); ?>
</body>
</html>

