<?php
if(!defined('ABSPATH'))exit;
function pe_contact_result(){
    $messages=array('sent'=>'Your message was submitted. Thank you for getting in touch.','invalid'=>'Please complete every field with a valid email address.','failed'=>'We could not send your message. Please try again later.','wait'=>'Please wait a minute before sending another message.');
    $s=ews_param('message_status');if(isset($messages[$s]))echo '<p class="pe-message" role="status">'.esc_html($messages[$s]).'</p>';
}
function pe_contact_send(){
    check_admin_referer('pe_contact');
    $fields=array();foreach(array('name','email','subject','message','website') as $key)$fields[$key]=isset($_POST[$key])&&is_string($_POST[$key])?wp_unslash($_POST[$key]):'';
    $email=sanitize_email($fields['email']);$name=sanitize_text_field($fields['name']);$subject=sanitize_text_field($fields['subject']);$message=sanitize_textarea_field($fields['message']);
    $status='invalid';
    $ip=isset($_SERVER['REMOTE_ADDR'])?sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])):'';
    $key='pe_contact_'.hash_hmac('sha256',$ip,wp_salt());
    if($fields['website'])$status='invalid';
    elseif(get_transient($key))$status='wait';
    elseif($name&&is_email($email)&&$subject&&$message&&strlen($name)<=480&&strlen($message)<=20000&&strlen($subject)<=200){
        set_transient($key,1,MINUTE_IN_SECONDS);
        $ok=wp_mail(get_option('admin_email'),'Pure Elegance: '.$subject,"Name: ".$name."\nEmail: ".$email."\n\n".$message,array('Reply-To: '.$email));
        $status=$ok?'sent':'failed';
    }
    wp_safe_redirect(add_query_arg('message_status',$status,pe_page_url('contact')));exit;
}
add_action('admin_post_pe_contact','pe_contact_send');
add_action('admin_post_nopriv_pe_contact','pe_contact_send');
