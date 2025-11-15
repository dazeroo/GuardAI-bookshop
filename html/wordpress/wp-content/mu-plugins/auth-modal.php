<?php
/**
 * 로그인/회원가입 모달 (AJAX)
 * 숏코드: [auth_modal]
 */

if (!defined('ABSPATH')) exit;

/* === 숏코드 === */
add_shortcode('auth_modal', function () {
  ob_start();
  $can_register   = (bool) get_option('users_can_register');
  $login_redirect = home_url();
  ?>
  <div class="am-actions">
    <?php if (is_user_logged_in()): ?>
      <a class="am-btn" href="<?php echo esc_url(get_permalink(get_page_by_path('mypage'))); ?>">내 계정</a>
      <a class="am-btn am-outline" href="<?php echo esc_url(wp_logout_url(home_url())); ?>">로그아웃</a>
    <?php else: ?>
      <button class="am-btn" data-am-open="login">로그인</button>
      <?php if ($can_register): ?>
        <button class="am-btn am-outline" data-am-open="register">회원가입</button>
      <?php endif; ?>
    <?php endif; ?>
  </div>

  <!-- 로그인 모달 -->
  <div class="am-modal" id="am-login" aria-hidden="true">
    <div class="am-card">
      <button class="am-close" data-am-close>&times;</button>
      <h3 class="am-title">로그인</h3>
      <form id="am-login-form">
        <?php wp_nonce_field('am_login', 'am_login_nonce'); ?>
        <label>아이디
          <input type="text" name="log" required placeholder="아이디">
        </label>
        <label>비밀번호
          <input type="password" name="pwd" required placeholder="비밀번호">
        </label>
        <button class="am-btn am-full" type="submit">로그인</button>
        <?php if ($can_register): ?>
          <div class="am-switch">계정이 없나요? <a href="#" data-am-switch="register">회원가입</a></div>
        <?php endif; ?>
        <input type="hidden" name="redirect_to" value="<?php echo esc_attr($login_redirect); ?>">
      </form>
      <div class="am-msg" id="am-login-msg"></div>
    </div>
  </div>

  <!-- 회원가입 모달 -->
  <?php if ($can_register): ?>
  <div class="am-modal" id="am-register" aria-hidden="true">
    <div class="am-card">
      <button class="am-close" data-am-close>&times;</button>
      <h3 class="am-title">회원가입</h3>
      <form id="am-register-form">
        <?php wp_nonce_field('am_register', 'am_register_nonce'); ?>
        <label>아이디
          <input type="text" name="user_login" required>
        </label>
        <label>이메일
          <input type="email" name="user_email" required>
        </label>
        <label>비밀번호
          <input type="password" name="user_pass" required>
        </label>
        <label>비밀번호 확인
          <input type="password" name="user_pass2" required>
        </label>
        <button class="am-btn am-full" type="submit">회원가입</button>
        <div class="am-switch">이미 계정이 있나요? <a href="#" data-am-switch="login">로그인</a></div>
      </form>
      <div class="am-msg" id="am-register-msg"></div>
    </div>
  </div>
  <?php endif; ?>

  <style>
    .am-actions{display:flex;gap:10px;margin:12px 0}
    .am-btn{padding:10px 14px;border-radius:10px;background:#111;color:#fff;
      font-weight:700;border:none;cursor:pointer}
    .am-outline{background:#fff;color:#111;border:1px solid #ddd}
    .am-full{width:100%}
    .am-modal{position:fixed;inset:0;background:rgba(0,0,0,.4);display:none;
      align-items:center;justify-content:center;z-index:9999}
    .am-modal[aria-hidden="false"]{display:flex}
    .am-card{width:420px;background:#fff;border-radius:14px;padding:24px;position:relative}
    .am-close{position:absolute;top:8px;right:12px;font-size:20px;background:none;border:none}
    .am-title{margin:0 0 12px;font-size:20px;font-weight:700}
    label{display:block;margin-bottom:12px;font-weight:600}
    input[type="text"],input[type="email"],input[type="password"]{
      width:100%;height:42px;border:1px solid #ddd;border-radius:8px;padding:0 10px}
    .am-msg{margin-top:10px;color:#e11d48;font-weight:600}
    .am-switch{margin-top:10px;font-size:14px}
  </style>

  <script>
  (function(){
    const $ = (s,root=document)=>root.querySelector(s);
    const $$ = (s,root=document)=>Array.from(root.querySelectorAll(s));

    // 열기/닫기
    $$( '[data-am-open]' ).forEach(btn=>{
      btn.addEventListener('click', e=>{
        const modal = $('#am-'+e.currentTarget.dataset.amOpen);
        modal.setAttribute('aria-hidden','false');
      });
    });
    $$( '[data-am-close]' ).forEach(btn=>{
      btn.addEventListener('click', e=> e.target.closest('.am-modal').setAttribute('aria-hidden','true'));
    });
    $$( '[data-am-switch]' ).forEach(a=>{
      a.addEventListener('click', e=>{
        e.preventDefault();
        ['am-login','am-register'].forEach(id=>{ const m=document.getElementById(id); if(m) m.setAttribute('aria-hidden','true'); });
        $('#am-'+a.dataset.amSwitch).setAttribute('aria-hidden','false');
      });
    });

    // 로그인
    const loginForm = $('#am-login-form');
    if(loginForm){
      loginForm.addEventListener('submit', async e=>{
        e.preventDefault();
        const msg=$('#am-login-msg'); msg.textContent='';
        const fd=new FormData(loginForm); fd.append('action','am_ajax_login');
        const res=await fetch('<?php echo admin_url('admin-ajax.php'); ?>',{method:'POST',body:fd});
        const j=await res.json();
        if(j.success) location.href=j.data.redirect;
        else msg.textContent=j.data || '로그인 실패';
      });
    }

    // 회원가입
    const regForm = $('#am-register-form');
    if(regForm){
      regForm.addEventListener('submit', async e=>{
        e.preventDefault();
        const msg=$('#am-register-msg'); msg.textContent='';
        const fd=new FormData(regForm); fd.append('action','am_ajax_register');
        const res=await fetch('<?php echo admin_url('admin-ajax.php'); ?>',{method:'POST',body:fd});
        const j=await res.json();
        if(j.success){ msg.style.color='#16a34a'; msg.textContent='가입 완료!'; setTimeout(()=>location.reload(),700); }
        else msg.textContent=j.data || '회원가입 실패';
      });
    }
  })();
  </script>
  <?php
  return ob_get_clean();
});

/* === AJAX 로그인 === */
add_action('wp_ajax_nopriv_am_ajax_login','am_ajax_login');
function am_ajax_login(){
  if (!wp_verify_nonce($_POST['am_login_nonce']??'','am_login')) wp_send_json_error('잘못된 요청');
  $creds=[
    'user_login'=>sanitize_text_field($_POST['log']??''),
    'user_password'=>$_POST['pwd']??'',
    'remember'=>true,
  ];
  $user=wp_signon($creds,false);
  if(is_wp_error($user)) wp_send_json_error('아이디 또는 비밀번호가 올바르지 않습니다.');
  $redirect=$_POST['redirect_to']??home_url();
  wp_send_json_success(['redirect'=>$redirect]);
}

/* === AJAX 회원가입 === */
add_action('wp_ajax_nopriv_am_ajax_register','am_ajax_register');
function am_ajax_register(){
  if (!wp_verify_nonce($_POST['am_register_nonce']??'','am_register')) wp_send_json_error('잘못된 요청');
  if (!get_option('users_can_register')) wp_send_json_error('현재 회원가입이 비활성화되어 있습니다.');
  $login=sanitize_user($_POST['user_login']??'');
  $email=sanitize_email($_POST['user_email']??'');
  $pass=$_POST['user_pass']??''; $pass2=$_POST['user_pass2']??'';
  if(!$login||!$email||!$pass) wp_send_json_error('모든 항목을 입력해주세요.');
  if($pass!==$pass2) wp_send_json_error('비밀번호 확인이 일치하지 않습니다.');
  if(username_exists($login)||email_exists($email)) wp_send_json_error('이미 사용 중인 아이디/이메일입니다.');
  $user_id=wp_create_user($login,$pass,$email);
  if(is_wp_error($user_id)) wp_send_json_error('회원가입에 실패했습니다.');
  $user=get_user_by('id',$user_id); $user->set_role('subscriber');
  wp_set_current_user($user_id); wp_set_auth_cookie($user_id,true);
  wp_send_json_success('ok');
}

