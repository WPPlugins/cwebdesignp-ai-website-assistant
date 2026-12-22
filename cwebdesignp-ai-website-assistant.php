<?php
/**
 * Plugin Name: Cwebdesignp AI Website Assistant
 * Description: Connect your authorized website to the CP ChatBot hosted service.
 * Version: 2.0.1
 * Author: CP Web Design
 * Author URI: https://cwebdesignp.com/
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: cwebdesignp-ai-website-assistant
 */
if (!defined('ABSPATH')) exit;
const CPCHATBOT_WP_VERSION = '2.0.1';
function cpchatbot_wp_valid_id($id) {
    return is_string($id) && preg_match('/^[a-z][a-z0-9-]{2,39}$/D', $id) && $id !== 'dental-demo';
}
function cpchatbot_wp_sanitize($input) {
    $id = is_array($input) && isset($input['site']) && is_string($input['site']) ? trim($input['site']) : '';
    if ($id !== '' && !cpchatbot_wp_valid_id($id)) {
        add_settings_error('cpchatbot_wp_options','invalid_id',__('Invalid Website ID. Copy the exact ID from your CP ChatBot account.','cwebdesignp-ai-website-assistant'));
        return get_option('cpchatbot_wp_options', array());
    }
    return array('site'=>$id,'enabled'=>($id !== '' && !empty($input['enabled'])) ? 1 : 0);
}
function cpchatbot_wp_privacy_countries() {
    return ['MD'=>'Moldova', 'GB'=>'United Kingdom', 'AT'=>'Austria', 'BE'=>'Belgium', 'BG'=>'Bulgaria', 'HR'=>'Croatia', 'CY'=>'Cyprus', 'CZ'=>'Czechia', 'DK'=>'Denmark', 'EE'=>'Estonia', 'FI'=>'Finland', 'FR'=>'France', 'DE'=>'Germany', 'GR'=>'Greece', 'HU'=>'Hungary', 'IE'=>'Ireland', 'IT'=>'Italy', 'LV'=>'Latvia', 'LT'=>'Lithuania', 'LU'=>'Luxembourg', 'MT'=>'Malta', 'NL'=>'Netherlands', 'PL'=>'Poland', 'PT'=>'Portugal', 'RO'=>'Romania', 'SK'=>'Slovakia', 'SI'=>'Slovenia', 'ES'=>'Spain', 'SE'=>'Sweden', 'IS'=>'Iceland', 'LI'=>'Liechtenstein', 'NO'=>'Norway'];
}
function cpchatbot_wp_privacy_country_setting($value) {
    return is_string($value) && ($value==='INT' || isset(cpchatbot_wp_privacy_countries()[$value])) ? $value : '';
}
function cpchatbot_wp_privacy_country() {
    $choice=cpchatbot_wp_privacy_country_setting(get_option('cpchatbot_wp_privacy_country',''));
    if($choice==='INT')return '';
    if($choice!=='')return $choice;
    if(function_exists('wc_get_base_location')){
        $shop=wc_get_base_location();
        $country=cpchatbot_wp_privacy_country_setting($shop['country']??'');
        if($country!==''&&$country!=='INT')return $country;
    }
    if(preg_match('/(?:_|-)([A-Z]{2})(?:$|_)/',get_locale(),$match)&&isset(cpchatbot_wp_privacy_countries()[$match[1]]))return $match[1];
    return '';
}
function cpchatbot_wp_privacy_url() {
    $base='https://chat.cwebdesignp.com/index.php?cp_privacy=1';
    $country=cpchatbot_wp_privacy_country();
    return $country!==''?add_query_arg('country',$country,$base):$base;
}
function cpchatbot_wp_privacy_country_card() {
    $current=cpchatbot_wp_privacy_country_setting(get_option('cpchatbot_wp_privacy_country',''));
    $effective=cpchatbot_wp_privacy_countries()[cpchatbot_wp_privacy_country()]??__('International','cwebdesignp-ai-website-assistant');
    ?>
    <details class="card"><summary><?php esc_html_e('Privacy notice country','cwebdesignp-ai-website-assistant'); ?></summary>
        <p><?php esc_html_e('Automatic uses a supported WooCommerce store country or the WordPress site locale. Confirm the business location if the suggestion differs.','cwebdesignp-ai-website-assistant'); ?></p>
        <form method="post" action="options.php">
            <?php settings_fields('cpchatbot_wp_privacy_group'); ?>
            <label for="cpchatbot-privacy-country"><?php esc_html_e('Business country','cwebdesignp-ai-website-assistant'); ?></label>
            <select id="cpchatbot-privacy-country" name="cpchatbot_wp_privacy_country">
                <option value="" <?php selected($current,''); ?>><?php esc_html_e('Automatic','cwebdesignp-ai-website-assistant'); ?></option>
                <option value="INT" <?php selected($current,'INT'); ?>><?php esc_html_e('International','cwebdesignp-ai-website-assistant'); ?></option>
                <?php foreach(cpchatbot_wp_privacy_countries() as $code=>$label): ?>
                    <option value="<?php echo esc_attr($code); ?>" <?php selected($current,$code); ?>><?php echo esc_html($label); ?></option>
                <?php endforeach; ?>
            </select>
            <p><?php echo esc_html($effective); ?> · <a href="<?php echo esc_url(cpchatbot_wp_privacy_url()); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Preview CP ChatBot privacy notice','cwebdesignp-ai-website-assistant'); ?></a></p>
            <?php submit_button(__('Save privacy country','cwebdesignp-ai-website-assistant'),'secondary'); ?>
        </form>
    </details>
    <?php
}
add_action('admin_init', function(){
    register_setting('cpchatbot_wp_privacy_group','cpchatbot_wp_privacy_country',array('type'=>'string','sanitize_callback'=>'cpchatbot_wp_privacy_country_setting','default'=>''));
    register_setting('cpchatbot_wp_group','cpchatbot_wp_options',array('type'=>'array','sanitize_callback'=>'cpchatbot_wp_sanitize','default'=>array('site'=>'','enabled'=>0)));
});
add_action('admin_menu', function(){
    add_options_page('Cwebdesignp AI Website Assistant','Cwebdesignp AI Website Assistant','manage_options','cwebdesignp-ai-website-assistant','cpchatbot_wp_page');
});
add_action('admin_enqueue_scripts', function($hook){
    if ($hook !== 'settings_page_cwebdesignp-ai-website-assistant') return;
    wp_enqueue_style('cpchatbot-admin', plugins_url('admin.css', __FILE__), array(), CPCHATBOT_WP_VERSION);
});
add_action('admin_init', function(){
    if (function_exists('wp_add_privacy_policy_content')) {
        wp_add_privacy_policy_content('CP ChatBot', '<p>'.esc_html__('When you enable CP ChatBot, the hosted service processes website content and chat questions, including recent conversation context, to provide AI answers. The service may record usage and recommendation clicks. If enquiries are enabled, visitors can submit contact information and a message to the business. Registration uses the administrator email and website domain. Contact your site administrator for data requests. Review the service data notice and adapt this text to your actual configuration. Disabling the plugin does not automatically delete the hosted account or stop already authorized scans.','cwebdesignp-ai-website-assistant').'</p><p><a href="https://chat.cwebdesignp.com/index.php?cp_service_notice=1">'.esc_html__('CP ChatBot service data notice','cwebdesignp-ai-website-assistant').'</a> · <a href="https://chat.cwebdesignp.com/index.php?cp_privacy=1">'.esc_html__('Privacy information','cwebdesignp-ai-website-assistant').'</a></p>');
    }
});
function cpchatbot_wp_page(){
    if (!current_user_can('manage_options')) return;
    $o=get_option('cpchatbot_wp_options',array());
    $id=$o['site']??''; $enabled=!empty($o['enabled']);
    ?>
    <div class="wrap cp15"><header class="cp15-head"><h1>Cwebdesignp AI Website Assistant</h1><p>Business assistant · V<?php echo esc_html(CPCHATBOT_WP_VERSION); ?></p></header>
    <hr class="wp-header-end">
    <p><?php esc_html_e('Connect your website to the CP ChatBot hosted service.','cwebdesignp-ai-website-assistant'); ?></p>
    <p class="description">CP ChatBot is a hosted service. Registration, AI processing, scanning and analytics require communication with its server. <a href="https://chat.cwebdesignp.com/index.php?cp_service_notice=1" target="_blank" rel="noopener noreferrer">Service and data notice</a>. No account is created and no service request is made just by installing the plugin. <a href="<?php echo esc_url(cpchatbot_wp_privacy_url()); ?>" target="_blank" rel="noopener noreferrer">Privacy information</a> · <a href="https://chat.cwebdesignp.com/index.php?cp_terms=1" target="_blank" rel="noopener noreferrer">Beta service terms</a></p>
    <?php cpchatbot_wp_beta_card(); cpchatbot_wp_v1051_data_controls(); cpchatbot_wp_privacy_country_card(); ?><div id="cp15-design"><?php cpchatbot_wp_v6_design_card(); ?></div>
    <?php settings_errors(); ?>
    <details class="card" id="cp15-commercial-connection" <?php if(cpchatbot_wp_rc15_commercial_context(cpchatbot_wp_v2_state(),cpchatbot_wp_beta_origin(),$o))echo 'open'; ?>><summary><?php esc_html_e('Existing customer · connection settings','cwebdesignp-ai-website-assistant'); ?></summary>
    <form method="post" action="options.php">
    <?php settings_fields('cpchatbot_wp_group'); ?>
    <table class="form-table"><tr><th scope="row"><label for="cpchatbot-site">Website ID</label></th><td><input id="cpchatbot-site" name="cpchatbot_wp_options[site]" class="regular-text" maxlength="40" pattern="[a-z][a-z0-9-]{2,39}" value="<?php echo esc_attr($id); ?>" placeholder="cp-test"><p class="description">Copy the public Website ID supplied by CP Web Design.</p></td></tr>
    <tr><th scope="row">Widget</th><td><label><input type="checkbox" name="cpchatbot_wp_options[enabled]" value="1" <?php checked($enabled); ?>> Enable CP ChatBot</label></td></tr></table>
    <p><strong>Local status:</strong> <?php echo esc_html($enabled && cpchatbot_wp_valid_id($id) ? 'Enabled — verify on your public website' : 'Disabled'); ?></p>
    <p class="description">The server controls domain authorization, plan and availability. Enabling this setting loads an external script from chat.cwebdesignp.com for visitors; chat messages, usage and recommendation clicks, and submitted enquiry data are processed by that service. Review your privacy notice before enabling.</p>
    <?php submit_button('Save settings'); ?></form>
    <p><a class="button" href="https://chat.cwebdesignp.com/index.php?cp_client=login" target="_blank" rel="noopener noreferrer">Open Client Portal · subscription, usage &amp; enquiries</a></p><p>For a different website without WordPress: <a href="https://chat.cwebdesignp.com/index.php?cp_free_portal=home" target="_blank" rel="noopener noreferrer">Universal Free Portal</a>. Existing WordPress profiles should remain managed here.</p></details></div>
    <?php
}
add_action('wp_enqueue_scripts',function(){
    $o=get_option('cpchatbot_wp_options',array());
    if (cpchatbot_wp_v4_local_enabled() && empty($o['enabled'])) { cpchatbot_wp_v4_enqueue(); return; }
    if (empty($o['enabled']) || !cpchatbot_wp_valid_id($o['site']??'')) return;
    $url='https://chat.cwebdesignp.com/index.php?cp_widget=loader&site='.rawurlencode($o['site']).((cpchatbot_wp_v6_design()['commercial_auto']??1)?'&design=auto':'');
    $country=cpchatbot_wp_privacy_country();
    if($country!=='')$url=add_query_arg('country',$country,$url);
    wp_enqueue_script('cpchatbot-wp-loader',$url,array(),CPCHATBOT_WP_VERSION,array('strategy'=>'defer','in_footer'=>true));
});

// Beta registration: no external request on installation, no changes to live widget settings.
function cpchatbot_wp_beta_origin() {
    $url=wp_parse_url(home_url('/'));
    if (!is_array($url)||strtolower($url['scheme']??'')!=='https'||empty($url['host'])||isset($url['user'])||isset($url['pass'])||(isset($url['port'])&&(int)$url['port']!==443)) return '';
    $host=strtolower($url['host']);
    if (!preg_match('/^(?=.{4,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/D',$host)) return '';
    return 'https://'.$host;
}
// Beta 2: a private installation secret is never rendered or returned by the proof endpoint.
function cpchatbot_wp_v2_state(){ $s=get_option('cpchatbot_wp_v2_registration',array());return is_array($s)?$s:array(); }
add_action('rest_api_init',function(){
    register_rest_route('cp-chatbot/v1','/proof',array('methods'=>'GET','permission_callback'=>'__return_true','callback'=>function(WP_REST_Request $request){
        $query=$request->get_query_params();
        $value=$query['cp_probe']??null;
        $probe=is_string($value)&&preg_match('/^[a-f0-9]{64}$/D',$value)?$value:'';
        $candidate=get_option('cpchatbot_wp_recovery145',array());
        if(is_array($candidate)&&($candidate['until']??0)>time()&&($candidate['origin']??'')===cpchatbot_wp_beta_origin()&&is_string($candidate['secret']??null)&&preg_match('/^[a-f0-9]{64}$/D',$candidate['secret'])&&$probe!==''&&hash_equals(hash('sha256','cpchatbot-domain-v2:'.$candidate['secret']),$probe)){
            $response=new WP_REST_Response(array('proof'=>hash('sha256','cpchatbot-domain-v2:'.$candidate['secret'])),200);$response->header('Cache-Control','no-store, max-age=0');return $response;
        }
        $s=cpchatbot_wp_v2_state();$secret=$s['secret']??'';
        if(!is_string($secret)||!preg_match('/^[a-f0-9]{64}$/D',$secret)||(($s['proof_until']??0)<time()&&!( !empty($s['auto_sync_local'])&&($s['status']??'')==='verified'&&$probe!==''&&hash_equals(hash('sha256','cpchatbot-domain-v2:'.$secret),$probe) ))||($s['origin']??'')!==cpchatbot_wp_beta_origin())return new WP_Error('cp_proof_unavailable','Proof unavailable',array('status'=>404));
        $response=new WP_REST_Response(array('proof'=>hash('sha256','cpchatbot-domain-v2:'.$secret)),200);
        $response->header('Cache-Control','no-store, max-age=0');return $response;
    }));
});
function cpchatbot_wp_v2_request($action,$payload){
    $res=wp_safe_remote_post('https://chat.cwebdesignp.com/index.php?cp_verify='.$action,array('timeout'=>75,'redirection'=>0,'sslverify'=>true,'headers'=>array('Content-Type'=>'application/json'),'body'=>wp_json_encode($payload),'limit_response_size'=>262144));
    if(is_wp_error($res))return array('ok'=>false,'error'=>'network_error');$r=json_decode(wp_remote_retrieve_body($res),true);return is_array($r)?$r:array('ok'=>false,'error'=>'invalid_response');
}
function cpchatbot_wp_rc15_commercial_context($s,$origin,$o){
    $f=is_array($s['free_setup']??null)?$s['free_setup']:array();
    $conflict=$origin!==''&&($s['origin']??'')===$origin&&($s['status']??'')==='verified'&&(($f['state']??'')==='domain_already_registered'||($f['reason']??'')==='domain_in_use');
    $connected=cpchatbot_wp_valid_id($o['site']??'');
    return $conflict||$connected;
}
function cpchatbot_wp_beta_card(){
    $origin=cpchatbot_wp_beta_origin();$s=cpchatbot_wp_v2_state();$status=$s['status']??'';
    $notice=get_transient('cpchatbot_wp_beta_notice_'.get_current_user_id());delete_transient('cpchatbot_wp_beta_notice_'.get_current_user_id());
    ?>
    <?php $o=get_option('cpchatbot_wp_options',array());if(cpchatbot_wp_rc15_commercial_context($s,$origin,$o)): ?>
    <div class="card"><h2>Existing commercial website</h2>
    <?php if(is_array($notice)&&isset($notice['message'])): ?><div class="notice <?php echo !empty($notice['ok'])?'notice-success':'notice-error'; ?> inline"><p><?php echo esc_html($notice['message']); ?></p></div><?php endif; ?>
    <p><strong>Detected website:</strong> <?php echo esc_html($origin?:'Public HTTPS website required'); ?></p>
    <?php if(cpchatbot_wp_valid_id($o['site']??'')): ?><p><strong>Configured Website ID:</strong> <?php echo esc_html($o['site']); ?> · <?php echo !empty($o['enabled'])?'Widget enabled locally':'Widget disabled locally'; ?></p><?php else: ?><p>Connect using the Website ID supplied by CP Web Design in connection settings below.</p><?php endif; ?>
    <p>This website has an existing commercial connection or a commercial domain registration. Free account recovery does not sign you in to your commercial account, change your subscription or enable the widget. Sign in to your Client Portal to manage your subscription and website. The portal confirms your actual plan and access.</p>
    <p><a class="button button-primary" href="https://chat.cwebdesignp.com/index.php?cp_client=login" target="_blank" rel="noopener noreferrer">Open Client Portal</a> <a class="button" href="#cp15-commercial-connection">Connection settings</a> <a class="button" href="https://chat.cwebdesignp.com/index.php?cp_checkout=1" target="_blank" rel="noopener noreferrer">Preview subscription options</a></p>
    <p class="description">Forgot your commercial login details? <a href="https://chat.cwebdesignp.com/index.php?cp_client=recover" target="_blank" rel="noopener noreferrer">Recover commercial account / My websites</a> using your registered email. Each website has an independent subscription. Existing WordPress settings are retained. Never share verification codes or passwords.</p>
    <?php if(!empty($s['secret'])&&($s['origin']??'')===$origin): ?><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_beta_status"><?php wp_nonce_field('cpchatbot_wp_beta_status'); ?><?php submit_button('Refresh verification status','secondary'); ?></form><?php endif; ?>
    </div><?php return; endif; ?>
    <div class="card"><h2><?php echo $status==='verified'&&($s['free_setup']['state']??'')==='ready'?'Your Free dashboard':'Start free · Setup beta'; ?></h2>
    <p><a href="https://chat.cwebdesignp.com/index.php?cp_client=recover" target="_blank" rel="noopener noreferrer">Already have a Starter or Business account? Verify your email and choose your website.</a></p><p>Verify your website and email without an invitation, API key or payment. Create a private Free profile and scan relevant public pages. Review the scanned content, test the AI privately, then enable the public widget if you choose.</p>
    <?php if(is_array($notice)&&isset($notice['message'])): ?><div class="notice <?php echo !empty($notice['ok'])?'notice-success':'notice-error'; ?> inline"><p><?php echo esc_html($notice['message']); ?></p></div><?php endif; ?>
    <p><strong>Detected website:</strong> <?php echo esc_html($origin?:'Public HTTPS website required'); ?></p>
    <?php if(!empty($s['secret'])): ?><p class="description">Central engine: <?php echo esc_html($s['server_version']??'Unknown — refresh verification status'); ?>. Last confirmed status: <?php echo !empty($s['status_checked_at'])?esc_html(gmdate('Y-m-d H:i',(int)$s['status_checked_at']).' UTC'):'Not checked yet'; ?>. Updating the plugin does not reset your registration or widget settings.</p><?php if(($s['origin']??'')!==$origin): ?><p class="notice notice-warning inline">The website address differs from the registered domain. Do not reset the existing registration; contact support to review the domain change.</p><?php endif; ?><?php endif; ?>
    <?php if($status==='verified'): ?><p><strong>✓ Email and domain verified.</strong> Your verification is complete. Existing widget settings are unchanged.</p>
    <?php $f=is_array($s['free_setup']??null)?$s['free_setup']:array();if(!empty($f['id'])): ?><p><strong>Private Free setup ID:</strong> <?php echo esc_html($f['id']); ?></p><p><strong>Setup status:</strong> <?php echo esc_html($f['state']??''); ?></p><?php endif; ?>
    <?php if(($f['state']??'')==='ready'): ?>
    <?php cpchatbot_wp_v15_overview($f); ?>
    <details class="cp15-section" id="cp15-analytics" <?php if(cpchatbot_wp_query_choice('cp_analytics',array('1'))==='1')echo 'open'; ?>><summary>Performance · Smart Analytics</summary><?php cpchatbot_wp_v14_analytics($s); ?></details>
    <details class="cp15-section" id="cp15-knowledge" <?php if(!empty($f['candidate'])||empty($f['ai_enabled'])||cpchatbot_wp_query_choice('cp_section',array('knowledge'))==='knowledge')echo 'open'; ?>><summary>Website knowledge &amp; automatic updates</summary><p><strong>Website scanned:</strong> <?php echo esc_html($f['title']??''); ?></p><details><summary>Current website content</summary><?php cpchatbot_wp_v71_review($f); ?></details><?php cpchatbot_wp_v7_scan_card($f); ?></details>
    <details class="cp15-section" id="cp15-widget" <?php if(empty($f['ai_enabled'])||!cpchatbot_wp_v4_local_enabled()||is_array(get_transient('cpchatbot_wp_v4_preview_'.get_current_user_id())))echo 'open'; ?>><summary>AI test &amp; public widget</summary><?php cpchatbot_wp_v4_card($s,$f); ?></details>
    <details class="cp15-section" id="cp15-sales" <?php if(cpchatbot_wp_query_choice('cp_lead_inbox',array('1'))==='1')echo 'open'; ?>><summary>Sales Desk &amp; email notifications</summary><?php cpchatbot_wp_v12_leads($s,$f); ?></details>
    <?php cpchatbot_wp_v15_plans(); ?>
    <?php else: ?><?php if(!empty($f['reason'])): ?><p><?php echo esc_html(cpchatbot_wp_v3_reason($f['reason'])); ?></p><?php endif; ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_free_setup"><?php wp_nonce_field('cpchatbot_wp_free_setup'); ?><p><label><input type="checkbox" name="scan_consent" value="1" required> I authorize CP ChatBot to verify this website again and read its relevant public pages to prepare a private Free profile.</label></p><?php submit_button(empty($f)?'Set up Free chatbot':'Retry Free setup'); ?></form><?php endif; ?><?php else: ?>
    <?php if(!empty($s['secret'])): ?><p><strong>Status:</strong> <?php echo esc_html($status?:'Request not completed'); ?><?php if(!empty($s['domain_verified']))echo ' · Domain verified'; ?></p><?php endif; ?>
    <?php if($status==='email_pending'||$status==='mail_sending'||$status==='checking_domain'||$status==='requesting'): ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_beta_verify"><?php wp_nonce_field('cpchatbot_wp_beta_verify'); ?><p><label>Email verification code<br><input name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{8}" maxlength="8" minlength="8" required></label></p><?php submit_button('Verify email'); ?></form>
    <?php endif; ?>
    <?php if($origin!==''): ?><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_beta_start"><?php wp_nonce_field('cpchatbot_wp_beta_start'); ?><p><label>Email address<br><input name="email" type="email" class="regular-text" value="<?php echo esc_attr($s['email']??''); ?>" <?php if(!empty($s['secret']))echo 'readonly'; ?> required maxlength="254" autocomplete="email"></label></p><p><label><input type="checkbox" name="consent" value="1" required> I agree to send my email, website origin and verification information to CP ChatBot at chat.cwebdesignp.com and receive an email verification code. A temporary proof will be published on this website. No visitor data is sent by this registration.</label></p><?php submit_button(empty($s['secret'])?'Send verification code':'Request / retry verification code'); ?></form><?php endif; ?>
    <?php endif; ?>
    <?php if(!empty($s['secret'])): ?><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_beta_status"><?php wp_nonce_field('cpchatbot_wp_beta_status'); ?><?php submit_button('Refresh verification status','secondary'); ?></form><?php endif; ?>
    <?php if(!empty($s['secret'])&&$status!=='verified'): ?><details><summary>Change email / reset local registration</summary><p>This clears the local secret only. The server's existing record and rate limits still apply; a new registration may require waiting or revocation by the service administrator.</p><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_beta_reset"><?php wp_nonce_field('cpchatbot_wp_beta_reset'); ?><?php submit_button('Reset local registration','secondary'); ?></form></details><?php endif; ?>
    <?php if($origin!==''): ?><details><summary>Recover existing Free account</summary><p>Use the original verified email. Recovery verifies website ownership and replaces the private key without creating a new account. Existing data and local design settings are retained.</p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_recovery_start"><?php wp_nonce_field('cpchatbot_wp_recovery_start'); ?><p><label>Original verified email <input type="email" name="email" required maxlength="254" value="<?php echo esc_attr($s['email']??''); ?>"></label></p><p><label><input type="checkbox" name="consent" value="1" required> I authorize website verification and an account recovery email from CP ChatBot.</label></p><?php submit_button('Send recovery code','secondary'); ?></form>
    <?php $recovery=get_option('cpchatbot_wp_recovery145',array());if(is_array($recovery)&&($recovery['until']??0)>time()): ?><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_recovery_finish"><?php wp_nonce_field('cpchatbot_wp_recovery_finish'); ?><p><label>8-digit code <input name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{8}" maxlength="8" required></label></p><?php submit_button('Recover account','secondary'); ?></form><?php endif; ?></details><?php endif; ?>
    </div><?php
}
function cpchatbot_wp_v2_finish($ok,$msg){set_transient('cpchatbot_wp_beta_notice_'.get_current_user_id(),array('ok'=>$ok,'message'=>$msg),90);wp_safe_redirect(admin_url('options-general.php?page=cwebdesignp-ai-website-assistant'));exit;}
function cpchatbot_wp_v2_error($r){$map=array('registration_closed'=>'Verification beta is currently closed.','server_not_ready'=>'The service email configuration is not ready.','domain_verification_failed'=>'Domain proof could not be read. Check that the public WordPress REST API is accessible and retry after one minute.','retry_later'=>'Please wait at least one minute before retrying.','code_already_requested'=>'A code was already requested. Check your inbox or refresh status.','daily_beta_limit'=>'The daily beta limit has been reached. Try tomorrow.','daily_registration_limit'=>'Too many requests for this email or website. Try tomorrow.','registration_exists'=>'An existing beta verification is associated with this website or installation.','invalid_code'=>'Incorrect verification code.','code_expired_or_locked'=>'Code expired or locked. Request a new code.','network_error'=>'Service connection interrupted. Refresh verification status before retrying.','unknown_registration'=>'No server registration was found. Retry the request.');return $map[$r['error']??'']??'Verification unavailable. Retry or contact CP Web Design.';}
/**
 * Read a scalar; callers validate choices and identifiers or sanitize free text.
 */
function cpchatbot_wp_form_field(array $fields, $name) {
    $value = $fields[$name] ?? null;
    return is_string($value) ? $value : '';
}
function cpchatbot_wp_v2_guard($nonce) {
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('Forbidden','cwebdesignp-ai-website-assistant'), '', array('response'=>403));
    }
    check_admin_referer($nonce);
    return wp_unslash($_POST);
}
function cpchatbot_wp_v2_apply($s,$r){if(!empty($r['ok'])&&is_string($r['status']??null)){$s['status']=$r['status'];if(isset($r['domain_verified']))$s['domain_verified']=($r['domain_verified']===true);if(array_key_exists('free_setup',$r))$s['free_setup']=is_array($r['free_setup'])?$r['free_setup']:array();if($r['status']==='verified')$s['proof_until']=0;if(isset($r['server_version'])&&is_string($r['server_version'])&&preg_match('/^[0-9]+\.[0-9]+\.[0-9]+(?:-rc\.[0-9]+(?:\.[0-9]+)?)?$/D',$r['server_version']))$s['server_version']=$r['server_version'];update_option('cpchatbot_wp_v2_registration',$s,false);}}
add_action('admin_post_cpchatbot_wp_beta_start',function(){
    $fields=cpchatbot_wp_v2_guard('cpchatbot_wp_beta_start');$origin=cpchatbot_wp_beta_origin();$email=strtolower(sanitize_email(cpchatbot_wp_form_field($fields,'email')));
    if($origin===''||!is_email($email)||(cpchatbot_wp_form_field($fields,'consent'))!=='1')cpchatbot_wp_v2_finish(false,'Check your website, email and consent.');
    $s=cpchatbot_wp_v2_state();if(!empty($s['secret'])&&(($s['email']??'')!==$email||($s['origin']??'')!==$origin||($s['status']??'')==='verified'))cpchatbot_wp_v2_finish(false,'Existing local registration. Refresh its status first.');
    if(empty($s['secret']))$s=array('secret'=>bin2hex(random_bytes(32)),'email'=>$email,'origin'=>$origin);
    $s['proof_until']=time()+1800;$s['status']='requesting';update_option('cpchatbot_wp_v2_registration',$s,false);
    $r=cpchatbot_wp_v2_request('start',array('email'=>$email,'website'=>$origin,'secret'=>$s['secret'],'consent'=>true));cpchatbot_wp_v2_apply($s,$r);
    if(!empty($r['ok']))cpchatbot_wp_v2_finish(true,!empty($r['mail_accepted'])?'Domain verified. Check your email for the 8-digit code.':'Domain verified, but email delivery could not be confirmed. Check your inbox; refresh status before retrying.');
    cpchatbot_wp_v2_finish(false,cpchatbot_wp_v2_error($r));
});
add_action('admin_post_cpchatbot_wp_beta_verify',function(){$fields=cpchatbot_wp_v2_guard('cpchatbot_wp_beta_verify');$s=cpchatbot_wp_v2_state();$code=trim(cpchatbot_wp_form_field($fields,'code'));if(empty($s['secret'])||!preg_match('/^[0-9]{8}$/D',$code))cpchatbot_wp_v2_finish(false,'Enter the 8-digit code.');$r=cpchatbot_wp_v2_request('verify',array('secret'=>$s['secret'],'code'=>$code));cpchatbot_wp_v2_apply($s,$r);cpchatbot_wp_v2_finish(!empty($r['ok']),!empty($r['ok'])?'Email and domain verified. No AI has been activated.':cpchatbot_wp_v2_error($r));});
add_action('admin_post_cpchatbot_wp_beta_status',function(){cpchatbot_wp_v2_guard('cpchatbot_wp_beta_status');$s=cpchatbot_wp_v2_state();if(empty($s['secret']))cpchatbot_wp_v2_finish(false,'No local registration.');$origin=cpchatbot_wp_beta_origin();if($origin===''||($s['origin']??'')!==$origin)cpchatbot_wp_v2_finish(false,'Registered domain differs from this website. Existing registration preserved.');$r=cpchatbot_wp_v2_request('status',array('secret'=>$s['secret'],'origin'=>$origin));if(!empty($r['ok'])){$s['status_checked_at']=time();$s['offer_prices']=cpchatbot_wp_rc4_prices($r['offer_prices']??null);$s['offer_prices_at']=$s['offer_prices']?time():0;$s['offer_terms']=cpchatbot_wp_rc13_terms($r['offer_terms']??null,$s['offer_prices']);}cpchatbot_wp_v2_apply($s,$r);cpchatbot_wp_v2_finish(!empty($r['ok']),!empty($r['ok'])?'Verification status refreshed.':cpchatbot_wp_v2_error($r));});
add_action('admin_post_cpchatbot_wp_beta_reset',function(){cpchatbot_wp_v2_guard('cpchatbot_wp_beta_reset');$s=cpchatbot_wp_v2_state();if(($s['status']??'')==='verified')cpchatbot_wp_v2_finish(false,'Verified registration cannot be reset here.');delete_option('cpchatbot_wp_v2_registration');cpchatbot_wp_v2_finish(true,'Local registration reset. Server limits remain in effect.');});

// Beta 21: keep recovery credentials server-side, separately from the active registration.
add_action('admin_post_cpchatbot_wp_recovery_start',function(){
    $fields=cpchatbot_wp_v2_guard('cpchatbot_wp_recovery_start');$origin=cpchatbot_wp_beta_origin();$s=cpchatbot_wp_v2_state();
    $email=strtolower(sanitize_email(cpchatbot_wp_form_field($fields,'email')));
    if($origin===''||!is_email($email)||(cpchatbot_wp_form_field($fields,'consent'))!=='1'||(!empty($s['secret'])&&($s['origin']??'')!==$origin))cpchatbot_wp_v2_finish(false,'Check the website, email and consent. Existing registration was not changed.');
    $c=get_option('cpchatbot_wp_recovery145',array());
    if(!is_array($c)||($c['until']??0)<=time()||($c['origin']??'')!==$origin||($c['email']??'')!==$email){$c=array('secret'=>bin2hex(random_bytes(32)),'origin'=>$origin,'email'=>$email,'until'=>time()+1800);update_option('cpchatbot_wp_recovery145',$c,false);}
    $r=cpchatbot_wp_v2_request('recovery_start',array('secret'=>$c['secret'],'origin'=>$origin,'email'=>$email));
    cpchatbot_wp_v2_finish(!empty($r['ok']),!empty($r['ok'])?'If eligible, a recovery code has been requested. Check your original mailbox.':'Recovery request unavailable. Check the website or retry later.');
});
add_action('admin_post_cpchatbot_wp_recovery_finish',function(){
    $fields=cpchatbot_wp_v2_guard('cpchatbot_wp_recovery_finish');$origin=cpchatbot_wp_beta_origin();$s=cpchatbot_wp_v2_state();$c=get_option('cpchatbot_wp_recovery145',array());
    $code=trim(cpchatbot_wp_form_field($fields,'code'));
    if(!is_array($c)||($c['until']??0)<=time()||($c['origin']??'')!==$origin||!preg_match('/^[0-9]{8}$/D',$code)||(!empty($s['secret'])&&($s['origin']??'')!==$origin))cpchatbot_wp_v2_finish(false,'Recovery expired or invalid. Existing registration was not changed.');
    $r=cpchatbot_wp_v2_request('recovery_finish',array('secret'=>$c['secret'],'origin'=>$origin,'email'=>$c['email'],'code'=>$code));
    if(empty($r['ok']))cpchatbot_wp_v2_finish(false,'Recovery code invalid, expired or unavailable. Existing local registration was not changed.');
    $status=cpchatbot_wp_v2_request('status',array('secret'=>$c['secret'],'origin'=>$origin));
    if(empty($status['ok'])||($status['status']??'')!=='verified')cpchatbot_wp_v2_finish(false,'Recovery confirmed but status unavailable. Retry the same recovery code; do not reset the local registration.');
    $s['secret']=$c['secret'];$s['origin']=$origin;$s['email']=$c['email'];$s['status_checked_at']=time();$s['proof_until']=0;$s['auto_sync_local']=!empty($status['free_setup']['auto_sync']['enabled']);
    cpchatbot_wp_v2_apply($s,$status);delete_option('cpchatbot_wp_recovery145');
    cpchatbot_wp_v2_finish(true,cpchatbot_wp_rc15_commercial_context(cpchatbot_wp_v2_state(),$origin,get_option('cpchatbot_wp_options',array()))?'Free verification recovered. Commercial access is separate; open Client Portal.':'Free account recovered. Existing data retained. Check widget activation and automatic updates.');
});
function cpchatbot_wp_v3_reason($reason){$m=array('domain_in_use'=>'This website already has a commercial CP ChatBot profile. Use a different website for the Free beta; existing settings have not changed.','registry_unavailable'=>'Commercial registry unavailable. Contact support.','domain_verification_failed'=>'Fresh domain verification failed. Check the public WordPress REST API.','robots_unavailable'=>'Could not read robots.txt.','robots_blocked'=>'Website robots.txt disallows the homepage scan.','page_unavailable'=>'Homepage could not be downloaded.','no_readable_content'=>'No readable homepage text found.','scan_unavailable'=>'Scanner unavailable.','setup_retry_later'=>'Wait five minutes before retrying setup.','setup_daily_limit'=>'Daily setup limit reached. Try tomorrow.','verification_required'=>'Verify your email and domain first.','registration_closed'=>'Free beta is currently closed.');return $m[$reason]??'Setup unavailable. Refresh status before retrying.';}
add_action('admin_post_cpchatbot_wp_free_setup',function(){
    $fields=cpchatbot_wp_v2_guard('cpchatbot_wp_free_setup');$s=cpchatbot_wp_v2_state();$origin=cpchatbot_wp_beta_origin();
    if(($s['status']??'')!=='verified'||empty($s['secret'])||$origin===''||($s['origin']??'')!==$origin||(cpchatbot_wp_form_field($fields,'scan_consent'))!=='1')cpchatbot_wp_v2_finish(false,'Verify your website and email and confirm scan consent.');
    $s['proof_until']=time()+300;update_option('cpchatbot_wp_v2_registration',$s,false);
    $r=cpchatbot_wp_v2_request('setup',array('secret'=>$s['secret'],'origin'=>$origin,'consent'=>true));
    $s['proof_until']=0;update_option('cpchatbot_wp_v2_registration',$s,false);cpchatbot_wp_v2_apply($s,$r);
    if(empty($r['ok']))cpchatbot_wp_v2_finish(false,cpchatbot_wp_v3_reason($r['error']??''));
    $f=$r['free_setup']??array();$ready=($f['state']??'')==='ready';cpchatbot_wp_v2_finish($ready,$ready?'Private Free profile prepared. Review the extracted content to continue.':cpchatbot_wp_v3_reason($f['reason']??''));
});


// Beta 4: Free runtime is separate from existing commercial settings.
function cpchatbot_wp_v4_local_enabled(){
    $s=cpchatbot_wp_v2_state();
    return !empty($s['free_local_enabled'])&&($s['origin']??'')===cpchatbot_wp_beta_origin()&&($s['status']??'')==='verified'&&!empty($s['free_setup']['widget_enabled']);
}
function cpchatbot_wp_v4_error($r){
    $m=array('free_ai_closed'=>'Free AI beta is currently paused by the service.','free_not_ready'=>'Free profile is not ready or has been revoked.','invalid_origin'=>'Website does not match the registration.','approval_required'=>'Review and approve your website content first.','widget_disabled'=>'Public widget is not enabled.','domain_in_use'=>'Website already has a commercial profile.','domain_verification_failed'=>'Domain proof could not be verified. Check the WordPress REST API.','free_request_limit'=>'Free daily or monthly message limit reached.','free_conversation_limit'=>'Monthly conversation limit reached.','session_limit'=>'This test session reached five messages. Start a new session.','platform_limit'=>'Free beta platform limit reached. Try later.','ai_not_ready'=>'AI service is not configured.','upstream_unavailable'=>'AI service temporarily unavailable. A reserved request counts toward your limit.','invalid_question'=>'Enter a short nonempty question (maximum 600 bytes).','network_error'=>'Service connection interrupted. Check status before retrying.');
    return $m[$r['error']??'']??'Free service unavailable. Refresh status or contact support.';
}
// Beta 8: private preview context scoped to the authenticated WordPress login.
function cpchatbot_wp_v8_preview_key($s){
    return 'cpchatbot_v8_ctx_'.hash('sha256',get_current_user_id().'|'.wp_get_session_token().'|'.($s['secret']??''));
}
function cpchatbot_wp_v4_card($s,$f){
    $usage=$f['usage']??array();$approved=!empty($f['ai_enabled']);$published=cpchatbot_wp_v4_local_enabled();
    $preview=get_transient('cpchatbot_wp_v4_preview_'.get_current_user_id());delete_transient('cpchatbot_wp_v4_preview_'.get_current_user_id());
    ?>
    <hr><h3>Free chatbot</h3><p><strong><?php echo esc_html((int)($usage['conversations']??0)); ?> / 20</strong> monthly sessions · <strong><?php echo esc_html((int)($usage['requests']??0)); ?> / 100</strong> monthly requests. Preview requests count too; usage is refreshed from the service.</p>
    <p>Beta limits: 5 messages per session, 10 requests per day. Replies use the approved website content. Optional contact enquiries can be enabled below; no automatic bookings.</p>
    <?php if(!$approved): ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_v4_manage"><input type="hidden" name="mode" value="approve"><?php wp_nonce_field('cpchatbot_wp_v4_manage'); ?><p><label><input type="checkbox" name="consent" value="1" required> I reviewed the extracted content above and authorize AI processing of that content and my test questions by CP ChatBot and its AI provider.</label></p><?php submit_button('Approve content & enable private test'); ?></form>
    <?php else: ?>
    <p><strong>Website content approved.</strong></p><h3>Private AI test</h3><p>Follow-up questions reuse the current test context for up to 30 minutes. A new test session clears context. Recent messages may be sent again to the AI provider.</p>
    <?php if(is_array($preview)): ?><div class="notice <?php echo !empty($preview['ok'])?'notice-success':'notice-error'; ?> inline"><p class="cp992-preview"><?php echo esc_html($preview['text']??''); ?></p></div><?php endif; ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_v4_manage"><input type="hidden" name="mode" value="preview"><?php wp_nonce_field('cpchatbot_wp_v4_manage'); ?><p><label>Test question<br><input type="text" name="question" maxlength="300" class="regular-text" required></label></p><p><label><input type="checkbox" name="new_session" value="1"> Start a new test session (uses another monthly session)</label></p><?php submit_button('Test AI'); ?></form>
    <h3>Public widget</h3><p>Local status: <strong><?php echo $published?'Enabled':'Disabled'; ?></strong>. Server availability and quota still apply.</p>
    <?php if(!$published): ?><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_v4_manage"><input type="hidden" name="mode" value="publish"><?php wp_nonce_field('cpchatbot_wp_v4_manage'); ?><p><label><input type="checkbox" name="consent" value="1" required> I authorize the public widget, have updated the website privacy notice and understand that visitor messages and recent conversation context are sent to CP ChatBot and its AI provider. The service also records usage and unique recommendation clicks. Visitors should not send sensitive information.</label></p><?php submit_button('Enable public widget'); ?></form>
    <?php else: ?><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_v4_manage"><input type="hidden" name="mode" value="disable"><?php wp_nonce_field('cpchatbot_wp_v4_manage'); ?><?php submit_button('Disable public widget','secondary'); ?></form><?php endif; ?>
    <?php endif;
}
add_action('admin_post_cpchatbot_wp_v4_manage',function(){
    $fields=cpchatbot_wp_v2_guard('cpchatbot_wp_v4_manage');$s=cpchatbot_wp_v2_state();$origin=cpchatbot_wp_beta_origin();
    if(empty($s['secret'])||($s['origin']??'')!==$origin||($s['status']??'')!=='verified'||($s['free_setup']['state']??'')!=='ready')cpchatbot_wp_v2_finish(false,'Verified Free profile required.');
    $mode=cpchatbot_wp_form_field($fields,'mode');$p=array('secret'=>$s['secret'],'origin'=>$origin);
    if($mode==='preview'){
        $question=trim(sanitize_text_field(cpchatbot_wp_form_field($fields,'question')));
        if($question===''||strlen($question)>600)cpchatbot_wp_v2_finish(false,'Enter a short question.');
        $contextKey=cpchatbot_wp_v8_preview_key($s);$ctx=get_transient($contextKey);
        if(!is_array($ctx)||empty($ctx['session'])||(cpchatbot_wp_form_field($fields,'new_session'))==='1'||($ctx['month']??'')!==gmdate('Y-m')){$ctx=array('session'=>bin2hex(random_bytes(16)),'month'=>gmdate('Y-m'),'context'=>'');}
        set_transient($contextKey,$ctx,600);
        $r=cpchatbot_wp_v2_request('free_chat',$p+array('question'=>$question,'session'=>$ctx['session'],'mode'=>'preview','context'=>$ctx['context']??''));
        if(!empty($r['ok'])){$ctx['context']=is_string($r['context']??null)&&strlen($r['context'])<=12000?$r['context']:'';set_transient($contextKey,$ctx,600);}
        set_transient('cpchatbot_wp_v4_preview_'.get_current_user_id(),array('ok'=>!empty($r['ok']),'text'=>!empty($r['ok'])?($r['answer']??''):cpchatbot_wp_v4_error($r)),90);
        $status=cpchatbot_wp_v2_request('status',array('secret'=>$s['secret']));cpchatbot_wp_v2_apply($s,$status);
        cpchatbot_wp_v2_finish(!empty($r['ok']),!empty($r['ok'])?'AI test completed.':cpchatbot_wp_v4_error($r));
    }
    if(!in_array($mode,array('approve','publish','disable'),true))cpchatbot_wp_v2_finish(false,'Unknown action.');
    if($mode==='publish'&&!empty(get_option('cpchatbot_wp_options',array())['enabled']))cpchatbot_wp_v2_finish(false,'An existing commercial widget is enabled. Free publication does not replace it.');
    if($mode!=='disable'&&(cpchatbot_wp_form_field($fields,'consent'))!=='1')cpchatbot_wp_v2_finish(false,'Consent required.');
    if($mode==='disable'){$s['free_local_enabled']=false;update_option('cpchatbot_wp_v2_registration',$s,false);}else{$s['proof_until']=time()+300;update_option('cpchatbot_wp_v2_registration',$s,false);}
    $r=cpchatbot_wp_v2_request('free_'.$mode,$p+array('consent'=>true));$s['proof_until']=0;
    if(!empty($r['ok'])&&$mode==='publish')$s['free_local_enabled']=true;
    update_option('cpchatbot_wp_v2_registration',$s,false);cpchatbot_wp_v2_apply($s,$r);
    cpchatbot_wp_v2_finish(!empty($r['ok']),!empty($r['ok'])?($mode==='approve'?'Content approved. You can now test AI.':($mode==='publish'?'Public widget enabled. Clear page cache and verify on your site.':'Public widget disabled. Clear page cache.')):cpchatbot_wp_v4_error($r));
});
function cpchatbot_wp_free_question_topics() {
    $state=cpchatbot_wp_v2_state();
    $pages=$state['free_setup']['pages']??array();
    if(!is_array($pages))return array();
    $patterns=array(
        'services'=>'services?|servicii|treatments?|leistungen|prestations|servicios|servizi|serviços|diensten|usługi|услуги',
        'menu'=>'menus?|meniu|menú|menù|speisekarte|меню',
        'products'=>'products?|produse|produkte|produits|productos|prodotti|produtos|producten|produkty|товары',
        'prices'=>'prices?|pricing|preturi|prețuri|tarife|preise|tarifs|precios|prezzi|preços|prijzen|cennik|цены',
        'contact'=>'contact(?:-us)?|contacte|kontakt|contacto|contatti|contactos|контакты',
        'about'=>'about(?:-us)?|despre(?:-noi)?|a-propos|chi-siamo|sobre-nos|over-ons|o-nas|о-нас',
    );
    $found=array();
    foreach(array_slice($pages,0,10) as $page){
        if(!is_array($page)||!is_string($page['path']??null)||!preg_match('~^/(?!/)~D',$page['path']))continue;
        $path=rawurldecode((string)wp_parse_url($page['path'],PHP_URL_PATH));
        foreach($patterns as $topic=>$pattern){
            if(preg_match('~(?:^|/)(?:'.$pattern.')(?:/|$)~iu',$path))$found[$topic]=true;
        }
    }
    return array_values(array_intersect(array_keys($patterns),array_keys($found)));
}
function cpchatbot_wp_v4_enqueue(){
    wp_enqueue_style('cpchatbot-free-widget',plugins_url('free-widget.css',__FILE__),array(),CPCHATBOT_WP_VERSION);
    wp_enqueue_script('cpchatbot-free-widget',plugins_url('free-widget.js',__FILE__),array(),CPCHATBOT_WP_VERSION,true);
    wp_localize_script('cpchatbot-free-widget','CPChatbotFree',array('endpoint'=>rest_url('cp-chatbot/v1/free-chat'),'leadEndpoint'=>rest_url('cp-chatbot/v1/free-lead'),'analyticsEndpoint'=>rest_url('cp-chatbot/v1/free-analytics-click'),'design'=>cpchatbot_wp_v6_design(),'siteName'=>get_bloginfo('name'),'privacyUrl'=>esc_url_raw(cpchatbot_wp_privacy_url()),'sitePrivacyUrl'=>esc_url_raw(get_privacy_policy_url()),'questionTopics'=>cpchatbot_wp_free_question_topics()));
}
add_action('rest_api_init',function(){
    register_rest_route('cp-chatbot/v1','/free-chat',array('methods'=>'POST','permission_callback'=>function($request){
        // Browser same-origin checks are not authentication; central quotas bound non-browser abuse.
        return cpchatbot_wp_v4_local_enabled()&&empty(get_option('cpchatbot_wp_options',array())['enabled'])&&$request->get_header('origin')===cpchatbot_wp_beta_origin()&&$request->get_header('x-cp-free')==='1'&&stripos($request->get_header('content-type'),'application/json')===0;
    },'callback'=>function($request){
        if(strlen($request->get_body())>16384)return new WP_Error('cp_bad_request','Invalid request',array('status'=>400));
        $p=$request->get_json_params();if(!is_array($p))return new WP_Error('cp_bad_request','Invalid request',array('status'=>400));$q=$p['question']??null;$session=$p['session']??null;$context=$p['context']??'';
        if(!is_string($context)||strlen($context)>12000)return new WP_Error('cp_bad_request','Invalid context',array('status'=>400));
        if(!is_string($q)||trim($q)===''||strlen($q)>600||!is_string($session)||!preg_match('/^[a-f0-9]{32}$/D',$session))return new WP_Error('cp_bad_request','Invalid request',array('status'=>400));
        $s=cpchatbot_wp_v2_state();$r=cpchatbot_wp_v2_request('free_chat',array('secret'=>$s['secret'],'origin'=>$s['origin'],'question'=>$q,'session'=>$session,'mode'=>'public','context'=>$context,'language'=>is_string($p['language']??null)&&in_array($p['language'],array('en','de','fr','es','it','pt','nl','pl','ro','ru'),true)?$p['language']:'en'));
        $out=new WP_REST_Response(!empty($r['ok'])?array('ok'=>true,'answer'=>$r['answer']??'','cards'=>is_array($r['cards']??null)?array_slice($r['cards'],0,3):array(),'lead_ticket'=>is_string($r['lead_ticket']??null)&&preg_match('/^\d{10}\.[a-f0-9]{64}$/D',$r['lead_ticket'])?$r['lead_ticket']:'','context'=>is_string($r['context']??null)&&strlen($r['context'])<=12000?$r['context']:''):array('ok'=>false,'message'=>cpchatbot_wp_v4_error($r),'error'=>sanitize_key($r['error']??'unavailable')),!empty($r['ok'])?200:429);$out->header('Cache-Control','no-store, max-age=0');return $out;
    }));
});

function cpchatbot_wp_v6_design(){
    $o=get_option('cpchatbot_wp_design_v6',array());return is_array($o)?$o:array();
}
function cpchatbot_wp_v6_design_card(){
    $o=cpchatbot_wp_v6_design(); ?>
    <details class="card" <?php if(cpchatbot_wp_query_choice('cp_section',array('design'))==='design')echo 'open'; ?>><summary>Smart design &amp; languages</summary><p>Free widget detects the website colors, font, name and available logo automatically. Ten interface languages are included. Automatic message language detection is best effort.</p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_v6_design"><?php wp_nonce_field('cpchatbot_wp_v6_design'); ?>
    <p><label>Free assistant name (optional)<br><input name="name" maxlength="60" value="<?php echo esc_attr($o['name']??''); ?>" placeholder="Automatic"></label></p>
    <p><label>Free accent color (optional HEX)<br><input name="accent" maxlength="7" pattern="#[0-9a-fA-F]{6}" value="<?php echo esc_attr($o['accent']??''); ?>" placeholder="Automatic"></label></p>
    <p><label><input type="checkbox" name="commercial_auto" value="1" <?php checked(!empty($o['commercial_auto']??1)); ?>> Match the commercial widget accent to the website.</label></p>
    <?php submit_button('Save appearance'); ?></form></details><?php
}
add_action('admin_post_cpchatbot_wp_v6_design',function(){
    $fields=cpchatbot_wp_v2_guard('cpchatbot_wp_v6_design');
    $name=sanitize_text_field(cpchatbot_wp_form_field($fields,'name'));
    $accent=trim(cpchatbot_wp_form_field($fields,'accent'));
    if($accent!==''&&!preg_match('/^#[0-9a-f]{6}$/iD',$accent))cpchatbot_wp_v2_finish(false,'Invalid HEX color.');
    update_option('cpchatbot_wp_design_v6',array('name'=>wp_html_excerpt($name,60,''),'accent'=>$accent,'commercial_auto'=>(cpchatbot_wp_form_field($fields,'commercial_auto'))==='1'),false);
    cpchatbot_wp_v2_finish(true,'Appearance saved. Clear the page cache if needed.');
});

// Beta 7: scan controls for an already verified Free website.
function cpchatbot_wp_v7_scan_card($f){
    $pages=$f['pages']??array();$c=$f['candidate']??null;
    ?><h3>Website knowledge</h3><p>Up to 10 public pages per scan (subject to time and website availability). The scanner prioritizes services, pricing, menu and contact pages. Existing approved content remains active until you approve the new scan.</p>
    <?php if(is_array($pages)&&$pages): ?><p><strong>Pages in current snapshot:</strong> <?php echo esc_html(count($pages)); ?></p><?php elseif(empty($pages)): ?><p>Current snapshot contains the original homepage only. Review the new scan below if available.</p><?php endif; ?>
    <?php cpchatbot_wp_v9_sync_card($f); ?>
    <?php if(!empty($f['scan_partial'])): ?><p>Limited scan: some links were not read (page cap, robots rules, content limit or unavailable pages).</p><?php endif; ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_v7_scan"><input type="hidden" name="mode" value="scan"><?php wp_nonce_field('cpchatbot_wp_v7_scan'); ?><p><label><input type="checkbox" name="consent" value="1" required> I authorize scanning public website pages.</label></p><?php submit_button('Read website','secondary'); ?></form>
    <?php if(is_array($c)&&!empty($c['revision'])): ?><h4 style="margin-top:20px">New content awaiting review</h4><p><?php echo esc_html(count($c['pages']??array())); ?> pages included. <?php if(!empty($c['partial']))echo 'Limited scan; not all pages were read.'; ?></p><?php cpchatbot_wp_v71_review($c); ?>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_v7_scan"><input type="hidden" name="mode" value="accept"><input type="hidden" name="revision" value="<?php echo esc_attr($c['revision']); ?>"><?php wp_nonce_field('cpchatbot_wp_v7_scan'); ?><p><label><input type="checkbox" name="consent" value="1" required> I reviewed this content and authorize its use by the assistant.</label></p><?php submit_button('Approve new content'); ?></form><?php endif;
}
add_action('admin_post_cpchatbot_wp_v7_scan',function(){
    $fields=cpchatbot_wp_v2_guard('cpchatbot_wp_v7_scan');$s=cpchatbot_wp_v2_state();$origin=cpchatbot_wp_beta_origin();$mode=cpchatbot_wp_form_field($fields,'mode');
    if(empty($s['secret'])||($s['origin']??'')!==$origin||($s['status']??'')!=='verified'||($s['free_setup']['state']??'')!=='ready'||(cpchatbot_wp_form_field($fields,'consent'))!=='1'||!in_array($mode,array('scan','accept'),true))cpchatbot_wp_v2_finish(false,'Verified Free profile and consent required.');
    $p=array('secret'=>$s['secret'],'origin'=>$origin,'consent'=>true);
    if($mode==='accept'){$revision=cpchatbot_wp_form_field($fields,'revision');if(!is_string($revision)||!preg_match('/^[a-f0-9]{32}$/D',$revision))cpchatbot_wp_v2_finish(false,'Refresh the scan review.');$p['revision']=$revision;}
    $s['proof_until']=time()+300;update_option('cpchatbot_wp_v2_registration',$s,false);
    $r=cpchatbot_wp_v2_request($mode==='scan'?'rescan':'rescan_accept',$p);$s['proof_until']=0;update_option('cpchatbot_wp_v2_registration',$s,false);cpchatbot_wp_v2_apply($s,$r);
    cpchatbot_wp_v2_finish(!empty($r['ok']),!empty($r['ok'])?($mode==='scan'?'Website read. Review the new content before approving.':'New website content saved. Existing activation and usage unchanged.'):(($r['error']??'')==='stale_scan_review'?'Scan changed. Refresh status and review the latest content.':cpchatbot_wp_v3_reason($r['error']??'')));
});


// Beta 7.1: presentation only; the saved preview and approval revision are unchanged.
function cpchatbot_wp_v71_groups($snapshot){
    $text=is_string($snapshot['preview']??null)?$snapshot['preview']:'';
    $pages=is_array($snapshot['pages']??null)?$snapshot['pages']:array();
    $fallback=array(array('title'=>is_string($snapshot['title']??null)?$snapshot['title']:'Website content','path'=>'','text'=>$text));
    if($text===''||!$pages)return $fallback;
    $starts=array();$cursor=0;
    foreach($pages as $page){
        if(!is_array($page)||!is_string($page['path']??null)||!is_string($page['title']??null)||$page['path']===''||$page['path'][0]!=='/')return $fallback;
        $marker='['.$page['path'].'] '.$page['title'].' — ';
        // Use the actual source metadata, not arbitrary square brackets in page copy.
        $pos=strpos($text,$marker,$cursor);
        if($pos===false||(!$starts&&$pos!==0)||($pos>0&&$text[$pos-1]!==' '))return $fallback;
        $starts[]=array('title'=>$page['title'],'path'=>$page['path'],'start'=>$pos,'body'=>$pos+strlen($marker));
        $cursor=$pos+strlen($marker);
    }
    $out=array();
    foreach($starts as $i=>$entry){
        $end=$starts[$i+1]['start']??strlen($text);
        $out[]=array('title'=>$entry['title'],'path'=>$entry['path'],'text'=>trim(substr($text,$entry['body'],$end-$entry['body'])));
    }
    return $out;
}
function cpchatbot_wp_v71_points($text){
    // Split only at likely sentence boundaries; retain all words and punctuation.
    // No summarization, AI calls, or modification of prices/contact details.
    if($text==='')return array();
    $items=preg_split('/(?<=[.!?])\s+(?=[\p{Lu}\p{N}])/u',$text,-1,PREG_SPLIT_NO_EMPTY);
    return is_array($items)&&$items?$items:array($text);
}
function cpchatbot_wp_v71_review($snapshot){
    $groups=cpchatbot_wp_v71_groups($snapshot);$raw=is_string($snapshot['preview']??null)?$snapshot['preview']:'';
    if($raw===''){echo '<p>No extracted content available.</p>';return;}
    ?>
    <div style="margin:12px 0;display:grid;gap:8px">
      <p class="description" style="margin:0">Read the extracted text by page. Bullet points are display formatting only; approval uses the original text.</p>
      <?php foreach($groups as $i=>$group): $points=cpchatbot_wp_v71_points($group['text']); ?>
        <details style="border:1px solid #dcdcde;border-radius:6px;padding:10px 12px;background:#f6f7f7">
          <summary style="cursor:pointer;overflow-wrap:anywhere"><strong><?php echo esc_html(($i+1).'. '.($group['title']?:'Website content')); ?></strong><?php if($group['path']!==''): ?> <span class="description">· <?php echo esc_html($group['path']); ?></span><?php endif; ?> <span class="description">(<?php echo esc_html(count($points)); ?> text points)</span></summary>
          <ul style="list-style:disc;margin:12px 0 4px 22px;line-height:1.6;overflow-wrap:anywhere">
          <?php foreach($points as $point): ?><li style="margin-bottom:7px"><?php echo esc_html($point); ?></li><?php endforeach; ?>
          </ul>
        </details>
      <?php endforeach; ?>
      <details><summary style="cursor:pointer">View original extracted text</summary><p style="white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.6"><?php echo esc_html($raw); ?></p></details>
    </div><?php
}


// Beta 9: one-time consent for central automatic website updates.
function cpchatbot_wp_v9_sync_card($f){
    $a=is_array($f['auto_sync']??null)?$f['auto_sync']:array();$s=cpchatbot_wp_v2_state();$enabled=!empty($a['enabled']);
    ?><h4>Automatic website updates · every 12 hours</h4>
    <p><strong><?php echo $enabled?'Enabled':'Disabled'; ?></strong>. <?php echo $enabled?'Your website information is updated automatically. If an update is incomplete, your previous information is retained.':'Enable once after approving your website content.'; ?></p>
    <?php if($enabled&&!empty($a['next_due'])): ?><p>Next scheduled update (estimated): <?php echo esc_html(gmdate('Y-m-d H:i',(int)$a['next_due']).' UTC'); ?>.</p><?php endif; ?>
    <?php if($enabled): ?><p>Last automatic update: <?php echo !empty($a['last_success'])?esc_html(gmdate('Y-m-d H:i',(int)$a['last_success']).' UTC'):'Not yet run'; ?>. <?php if(($a['state']??'')==='kept_previous')echo 'Last attempt kept the previous content.'; ?> <?php if(!empty($f['candidate']))echo 'Review the pending manual scan before the next automatic update.'; ?></p><?php endif; ?>
    <?php if(!empty($f['ai_enabled'])||$enabled): ?><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_v9_sync"><input type="hidden" name="enabled" value="<?php echo $enabled?'0':'1'; ?>"><?php wp_nonce_field('cpchatbot_wp_v9_sync'); ?>
    <?php if(!$enabled): ?><p><label><input type="checkbox" name="consent" value="1" required> I authorize recurring reads of public website pages and automatic use of complete updated content by CP ChatBot and its AI provider. Domain verification stays available while sync is enabled.</label></p><?php endif; ?>
    <?php submit_button($enabled?'Disable automatic updates':'Enable automatic updates','secondary'); ?></form><?php endif; ?>
    <p class="description">Refresh verification status to see the latest update. During the pilot, update times may vary.</p><?php
}
add_action('admin_post_cpchatbot_wp_v9_sync',function(){
    $fields=cpchatbot_wp_v2_guard('cpchatbot_wp_v9_sync');$s=cpchatbot_wp_v2_state();$origin=cpchatbot_wp_beta_origin();$enabled=(cpchatbot_wp_form_field($fields,'enabled'))==='1';
    if(empty($s['secret'])||($s['origin']??'')!==$origin||($s['status']??'')!=='verified'||($enabled&&(cpchatbot_wp_form_field($fields,'consent'))!=='1'))cpchatbot_wp_v2_finish(false,'Verified website and consent required.');
    $previousSync=!empty($s['auto_sync_local']);
    $s['auto_sync_local']=$enabled;$s['proof_until']=$enabled?time()+300:0;update_option('cpchatbot_wp_v2_registration',$s,false);
    $r=cpchatbot_wp_v2_request('auto_sync',array('secret'=>$s['secret'],'origin'=>$origin,'enabled'=>$enabled,'consent'=>$enabled));
    $s['proof_until']=0;if(empty($r['ok']))$s['auto_sync_local']=$enabled&&$previousSync;update_option('cpchatbot_wp_v2_registration',$s,false);cpchatbot_wp_v2_apply($s,$r);
    cpchatbot_wp_v2_finish(!empty($r['ok']),!empty($r['ok'])?($enabled?'Automatic website updates enabled.':'Automatic website updates disabled.'):'Could not confirm sync settings. Refresh status before retrying.');
});

// Beta 12: the private registration secret never leaves the WordPress server.
function cpchatbot_wp_read_url($kind){
    return add_query_arg(array('page'=>'cwebdesignp-ai-website-assistant', $kind=>'1', 'cp_read_nonce'=>wp_create_nonce('cpchatbot_read_'.$kind)), admin_url('options-general.php'));
}
/**
 * Read a display filter only when it matches one of the supported values.
 * Authentication for private requests remains in cpchatbot_wp_read_allowed().
 */
function cpchatbot_wp_query_choice($name, array $choices) {
    // This only selects a display view. The explicit allowlist is checked before any value is returned.
    // phpcs:disable WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
    if (!isset($_GET[$name]) || !is_string($_GET[$name])) return '';
    $value = wp_unslash($_GET[$name]);
    // phpcs:enable WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
    return in_array($value,$choices,true) ? $value : '';
}
function cpchatbot_wp_read_allowed($kind){
    $nonce=isset($_GET['cp_read_nonce'])&&is_string($_GET['cp_read_nonce'])?sanitize_text_field(wp_unslash($_GET['cp_read_nonce'])):'';
    return current_user_can('manage_options') && cpchatbot_wp_query_choice($kind,array('1'))==='1' && wp_verify_nonce($nonce, 'cpchatbot_read_'.$kind);
}
function cpchatbot_wp_v12_leads($s,$f){
    $enabled=!empty($f['lead_enabled']);
    ?><hr><h3>Smart Sales Desk · Customer enquiries</h3><p>Free: 10 enquiries per UTC month, 3 per UTC day, one per chat. Visitors can send a contact request after a successful AI reply. Notifications go to your verified registration email. Contact details are not sent to AI. Enquiries expire after 7 days and are removed during maintenance or inbox access.</p>
    <p>Status: <strong><?php echo $enabled?'Enabled':'Disabled'; ?></strong></p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_v12_leads"><input type="hidden" name="mode" value="<?php echo $enabled?'disable':'enable'; ?>"><?php wp_nonce_field('cpchatbot_wp_v12_leads'); ?>
    <?php if(!$enabled): ?><p><label><input type="checkbox" name="consent" value="1" required> I authorize collection of visitor contact details for enquiries, have updated my privacy notice and will use the data only to respond to the enquiry.</label></p><?php endif; ?>
    <?php submit_button($enabled?'Disable enquiries':'Enable enquiries','secondary'); ?></form>
    <?php if(cpchatbot_wp_read_allowed('cp_lead_inbox')):
        $r=cpchatbot_wp_v2_request('lead_list',array('secret'=>$s['secret'],'origin'=>$s['origin']));
        if(empty($r['ok'])): ?><p>Could not load the private inbox.</p><?php else: ?>
        <p><strong><?php echo esc_html((int)($r['used']??0)); ?> / 10</strong> monthly enquiries</p>
        <?php $rows=is_array($r['rows']??null)?$r['rows']:array(); $stages=array('new'=>'New','qualified'=>'Qualified','progress'=>'In progress','closed'=>'Closed');$priorities=array('high'=>'High','normal'=>'Normal','low'=>'Low');$intents=array('purchase'=>'Purchase / booking interest','information'=>'Information request','review'=>'Review needed');$counts=array_fill_keys(array_keys($stages),0);foreach($rows as $entry){$k=$entry['status']??'new';if(isset($counts[$k]))$counts[$k]++;} ?>
        <p><?php foreach($stages as $k=>$label): ?><strong><?php echo esc_html($label.': '.$counts[$k]); ?></strong> &nbsp; <?php endforeach; ?></p>
        <p class="description">Suggested intent is inferred from enquiry wording, not confirmed purchase intent. Review and change the priority and stage as needed.</p>
        <form method="get" action="<?php echo esc_url(admin_url('options-general.php')); ?>"><input type="hidden" name="page" value="cwebdesignp-ai-website-assistant"><input type="hidden" name="cp_lead_inbox" value="1"><?php wp_nonce_field('cpchatbot_read_cp_lead_inbox','cp_read_nonce',false); ?><label>Stage <select name="cp_lead_stage"><option value="">All</option><?php $filter=cpchatbot_wp_query_choice('cp_lead_stage',array_keys($stages));foreach($stages as $k=>$label): ?><option value="<?php echo esc_attr($k); ?>" <?php selected($filter,$k); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></label> <button class="button">Filter</button></form>
        <?php if(empty($r['rows'])): ?><p>No enquiries yet.</p><?php endif;
        foreach($rows as $row): if(!is_array($row))continue; $stage=$row['status']??'new';$priority=$row['priority']??'normal';if(isset($stages[$filter])&&$filter!==$stage)continue; ?>
        <details style="border:1px solid #dcdcde;padding:10px;margin:8px 0"><summary><strong><?php echo esc_html($row['name']??''); ?></strong> · <?php echo esc_html(gmdate('Y-m-d H:i',(int)($row['created']??0)).' UTC'); ?> · <?php echo esc_html(($stages[$stage]??'New').' / '.($priorities[$priority]??'Normal')); ?></summary>
        <p>Email: <?php echo esc_html($row['email']??''); ?><br>Phone: <?php echo esc_html($row['phone']??''); ?></p><p style="overflow-wrap:anywhere;white-space:pre-wrap"><?php echo esc_html($row['message']??''); ?></p>
        <p>Notification: <?php echo esc_html($row['mail']??'unknown'); ?> · Suggested intent: <strong><?php echo esc_html($intents[$row['intent']??'review']??'Review needed'); ?></strong></p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_v12_leads"><input type="hidden" name="mode" value="update"><input type="hidden" name="id" value="<?php echo esc_attr($row['id']??''); ?>"><input type="hidden" name="revision" value="<?php echo esc_attr((int)($row['revision']??0)); ?>"><?php wp_nonce_field('cpchatbot_wp_v12_leads'); ?>
        <label>Stage <select name="stage"><?php foreach($stages as $k=>$label): ?><option value="<?php echo esc_attr($k); ?>" <?php selected($stage,$k); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></label> <label>Priority <select name="priority"><?php foreach($priorities as $k=>$label): ?><option value="<?php echo esc_attr($k); ?>" <?php selected($priority,$k); ?>><?php echo esc_html($label); ?></option><?php endforeach; ?></select></label> <?php submit_button('Save changes','secondary','submit',false); ?></form>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_v12_leads"><input type="hidden" name="mode" value="delete"><input type="hidden" name="id" value="<?php echo esc_attr($row['id']??''); ?>"><?php wp_nonce_field('cpchatbot_wp_v12_leads'); ?><label><input type="checkbox" name="consent" value="1" required> Confirm deletion</label><?php submit_button('Delete enquiry','secondary','submit',false); ?></form></details>
        <?php endforeach; endif; endif; ?>
    <p><a class="button" href="<?php echo esc_url(cpchatbot_wp_read_url('cp_lead_inbox')); ?>">View / refresh enquiries</a></p><?php
}
add_action('admin_post_cpchatbot_wp_v12_leads',function(){
    $fields=cpchatbot_wp_v2_guard('cpchatbot_wp_v12_leads');$s=cpchatbot_wp_v2_state();$origin=cpchatbot_wp_beta_origin();$mode=cpchatbot_wp_form_field($fields,'mode');
    if(empty($s['secret'])||($s['origin']??'')!==$origin||($s['status']??'')!=='verified'||!in_array($mode,array('enable','disable','delete','update'),true))cpchatbot_wp_v2_finish(false,'Verified Free profile required.');
    $p=array('secret'=>$s['secret'],'origin'=>$origin);
    if($mode==='update'){
        $id=cpchatbot_wp_form_field($fields,'id');$stage=cpchatbot_wp_form_field($fields,'stage');$priority=cpchatbot_wp_form_field($fields,'priority');$revision=cpchatbot_wp_form_field($fields,'revision');
        if(!is_string($id)||!preg_match('/^[a-f0-9]{24}$/D',$id)||!in_array($stage,array('new','qualified','progress','closed'),true)||!in_array($priority,array('high','normal','low'),true)||!is_string($revision)||!preg_match('/^[0-9]{1,9}$/D',$revision))cpchatbot_wp_v2_finish(false,'Invalid Sales Desk update.');
        $r=cpchatbot_wp_v2_request('lead_update',$p+array('id'=>$id,'status'=>$stage,'priority'=>$priority,'revision'=>(int)$revision));
        set_transient('cpchatbot_wp_beta_notice_'.get_current_user_id(),array('ok'=>!empty($r['ok']),'message'=>!empty($r['ok'])?'Sales Desk updated.':'Update failed or another change was saved. Review the latest record.'),90);
        wp_safe_redirect(cpchatbot_wp_read_url('cp_lead_inbox'));exit;
    }
    if($mode==='delete'){
        $id=cpchatbot_wp_form_field($fields,'id');if(!is_string($id)||!preg_match('/^[a-f0-9]{24}$/D',$id)||(cpchatbot_wp_form_field($fields,'consent'))!=='1')cpchatbot_wp_v2_finish(false,'Confirm deletion.');
        $r=cpchatbot_wp_v2_request('lead_delete',$p+array('id'=>$id));cpchatbot_wp_v2_finish(!empty($r['ok']),!empty($r['ok'])?'Enquiry deleted.':'Could not delete enquiry.');
    }
    $enabled=$mode==='enable';if($enabled&&(cpchatbot_wp_form_field($fields,'consent'))!=='1')cpchatbot_wp_v2_finish(false,'Consent required.');
    $s['proof_until']=$enabled?time()+300:0;update_option('cpchatbot_wp_v2_registration',$s,false);
    $r=cpchatbot_wp_v2_request('lead_settings',$p+array('enabled'=>$enabled,'consent'=>$enabled));$s['proof_until']=0;update_option('cpchatbot_wp_v2_registration',$s,false);cpchatbot_wp_v2_apply($s,$r);
    cpchatbot_wp_v2_finish(!empty($r['ok']),!empty($r['ok'])?($enabled?'Enquiries enabled.':'Enquiries disabled.'):'Could not confirm settings. Refresh status.');
});
add_action('rest_api_init',function(){
    register_rest_route('cp-chatbot/v1','/free-lead',array('methods'=>'POST','permission_callback'=>function($request){
        return cpchatbot_wp_v4_local_enabled()&&empty(get_option('cpchatbot_wp_options',array())['enabled'])&&$request->get_header('origin')===cpchatbot_wp_beta_origin()&&$request->get_header('x-cp-free')==='1'&&stripos($request->get_header('content-type'),'application/json')===0;
    },'callback'=>function($request){
        if(strlen($request->get_body())>8192)return new WP_Error('cp_bad_request','Invalid request',array('status'=>400));
        $p=$request->get_json_params();if(!is_array($p)||($p['consent']??false)!==true)return new WP_Error('cp_bad_request','Consent required',array('status'=>400));
        foreach(array('name','email','phone','message','ticket','session') as $k)if(!is_string($p[$k]??null))return new WP_Error('cp_bad_request','Invalid fields',array('status'=>400));
        $s=cpchatbot_wp_v2_state();$r=cpchatbot_wp_v2_request('lead_submit',array('secret'=>$s['secret'],'origin'=>$s['origin'],'name'=>$p['name'],'email'=>$p['email'],'phone'=>$p['phone'],'message'=>$p['message'],'ticket'=>$p['ticket'],'session'=>$p['session'],'consent'=>true));
        $out=new WP_REST_Response(!empty($r['ok'])?array('ok'=>true):array('ok'=>false,'error'=>sanitize_key($r['error']??'unavailable')),!empty($r['ok'])?200:400);$out->header('Cache-Control','no-store, max-age=0');return $out;
    }));
});

// Beta 14: request aggregates only on an explicit private admin page view.
function cpchatbot_wp_v14_analytics($s){
    if(!current_user_can('manage_options'))return;
    echo '<h3>Smart Analytics</h3><p class="description">Public activity for the current UTC calendar month, from the start of tracking. Private tests are excluded.</p>';
    if(cpchatbot_wp_read_allowed('cp_analytics')){
        $r=cpchatbot_wp_v2_request('analytics_read',array('secret'=>$s['secret'],'origin'=>$s['origin']));
        if(empty($r['ok']))echo '<p>Analytics unavailable. Try again later.</p>';
        else{
            $labels=array('conversations'=>'Public conversations','answers'=>'AI answers','leads'=>'Saved enquiries since tracking began','qualified_current'=>'Currently qualified enquiries created this month','cards'=>'Recommended cards issued','clicks'=>'Unique cards clicked','ctr'=>'Card click rate (%)','leads_per_100'=>'Enquiries per 100 public conversations');
            echo '<div class="cp15-grid">';
            foreach($labels as $key=>$label){$value=$r[$key]??null;echo '<div class="cp15-metric"><span>'.esc_html($label).'</span><strong>'.esc_html(is_numeric($value)?(string)$value.($key==='ctr'?'%':''):'—').'</strong></div>';}
            echo '</div><p class="description">Tracking since: '.esc_html(!empty($r['started'])?gmdate('Y-m-d',(int)$r['started']).' UTC':'No tracked activity yet').'. Clicks are unique per issued card; not proof of visits, purchases or revenue. Enquiries per 100 conversations is a ratio, not a customer conversion rate.</p>';

            $report=$r['report']??array();
            if(!empty($report['since'])&&is_array($report['periods']??null)){
                echo '<h4>Activity by period (UTC)</h4><p>Daily tracking since '.esc_html($report['since']).'. New conversations count the first recorded answer per session each UTC month.</p><div class="cp15-grid">';
                foreach(array(1=>'Today',7=>'Last 7 days',30=>'Last 30 days') as $n=>$label){$p=$report['periods'][$n]??array();if(!is_array($p['counts']??null))continue;echo '<div class="cp15-metric"><strong>'.esc_html($label).'</strong><span>'.(!empty($p['complete'])?'':'Partial period').'</span>';foreach(array('new_conversations'=>'New monthly conversations','answers'=>'AI answers','leads'=>'Saved enquiries','cards'=>'Cards issued','clicks'=>'Unique card clicks') as $k=>$name)echo '<span>'.esc_html($name).': '.esc_html((string)($p['counts'][$k]??'—')).'</span>';echo '</div>';}
                echo '</div><h4>Daily AI answers</h4><div class="cp998-bars">';$series=array_slice(is_array($report['series']??null)?$report['series']:array(),-30);$max=1;foreach($series as $v)$max=max($max,(int)($v['answers']??0));foreach($series as $v){echo '<div><span>'.esc_html(substr((string)($v['date']??''),5)).'</span> ';if(isset($v['answers']))echo '<meter min="0" max="'.esc_attr((string)$max).'" value="'.esc_attr((string)(int)$v['answers']).'" aria-label="'.esc_attr((string)$v['date'].' AI answers').'"></meter> '.esc_html((string)$v['answers']);else echo '—';echo '</div>';}echo '</div><h4>Top recommended pages (current month)</h4><ul>';foreach(array_slice(is_array($report['top_recommended']??null)?$report['top_recommended']:array(),0,5) as $v)echo '<li>'.esc_html((string)($v['title']??'')).' — '.esc_html((string)(int)($v['issued']??0)).'</li>';echo '</ul><p>Recommendations and enquiries are not confirmed sales.</p>';
            }else echo '<p>Daily history starts with the first activity after the server update.</p>';
        }
    }
    echo '<p><a class="button" href="'.esc_url(cpchatbot_wp_read_url('cp_analytics').'#cp15-analytics').'">View / refresh analytics</a></p>';
}
add_action('rest_api_init',function(){
    register_rest_route('cp-chatbot/v1','/free-analytics-click',array('methods'=>'POST','permission_callback'=>function($request){
        return cpchatbot_wp_v4_local_enabled()&&empty(get_option('cpchatbot_wp_options',array())['enabled'])&&$request->get_header('origin')===cpchatbot_wp_beta_origin()&&$request->get_header('x-cp-free')==='1'&&stripos($request->get_header('content-type'),'application/json')===0;
    },'callback'=>function($request){
        $p=$request->get_json_params();$ticket=is_array($p)?($p['ticket']??null):null;
        if(strlen($request->get_body())>512||!is_string($ticket)||strlen($ticket)>220||!preg_match('/^[a-z0-9-]+\.\d{4}-\d{2}\.[a-f0-9]{32}\.[a-f0-9]{64}$/D',$ticket))return new WP_Error('cp_bad_request','Invalid ticket',array('status'=>400));
        $s=cpchatbot_wp_v2_state();$r=cpchatbot_wp_v2_request('analytics_click',array('secret'=>$s['secret'],'origin'=>$s['origin'],'ticket'=>$ticket));
        $out=new WP_REST_Response(array('ok'=>!empty($r['ok'])),!empty($r['ok'])?200:400);$out->header('Cache-Control','no-store, max-age=0');return $out;
    }));
});

// Beta 15: presentation only. No change to quotas, permissions or billing.
function cpchatbot_wp_v15_overview($f){
    $u=is_array($f['usage']??null)?$f['usage']:array();
    $v=static function($k,$limit)use($u){return isset($u[$k])&&is_numeric($u[$k])?max(0,(int)$u[$k]).' / '.$limit:'— / '.$limit;};
    $metrics=array('Monthly sessions (incl. tests)'=>$v('conversations',20),'Monthly AI requests (incl. tests)'=>$v('requests',100),'Public widget'=>cpchatbot_wp_v4_local_enabled()?'Enabled locally':'Disabled','Automatic updates'=>!empty($f['auto_sync']['enabled'])?'12h · enabled':'Disabled');
    ?><div class="cp15-grid"><?php foreach($metrics as $label=>$value): ?><div class="cp15-metric"><span><?php echo esc_html($label); ?></span><strong><?php echo esc_html($value); ?></strong></div><?php endforeach; ?></div>
    <p class="description">Last saved status. Refresh verification status below for current server usage. Local widget status is not proof of public availability.</p>
    <?php $base=admin_url('options-general.php?page=cwebdesignp-ai-website-assistant'); ?><div class="cp15-nav"><a class="button" href="<?php echo esc_url(cpchatbot_wp_read_url('cp_analytics').'#cp15-analytics'); ?>">View analytics</a><a class="button" href="<?php echo esc_url(cpchatbot_wp_read_url('cp_lead_inbox').'#cp15-sales'); ?>">Open Sales Desk</a><a class="button" href="<?php echo esc_url(add_query_arg('cp_section','knowledge',$base).'#cp15-knowledge'); ?>">Website knowledge</a><a class="button" href="<?php echo esc_url(add_query_arg('cp_section','design',$base).'#cp15-design'); ?>">Appearance</a></div>
    <?php foreach(array('conversations'=>20,'requests'=>100) as $key=>$cap):
        if(!isset($u[$key])||!is_numeric($u[$key])||(int)$u[$key]<0)continue;
        $used=(int)$u[$key];$threshold=$used>=$cap?100:($used*100>=$cap*90?90:($used*100>=$cap*80?80:0));
        if(!$threshold)continue;
        $label=$key==='conversations'?'Monthly conversations':'Monthly AI requests';
        ?><p class="notice notice-warning inline"><?php echo esc_html($label.': '.$threshold.'% threshold reached in the last saved status. Refresh current usage before choosing a plan.'); ?></p><?php endforeach; ?>
    <?php
}
function cpchatbot_wp_rc4_prices($prices){
    if(!is_array($prices)||($prices['free']??null)!==0||!is_int($prices['starter']??null)||!is_int($prices['business']??null)||$prices['starter']<1||$prices['business']<$prices['starter']||$prices['business']>100000)return array();
    return array('free'=>0,'starter'=>$prices['starter'],'business'=>$prices['business']);
}
function cpchatbot_wp_rc13_terms($terms,$prices){
    if(!is_array($terms)||!is_array($prices)||!isset($prices['starter'],$prices['business']))return array();
    $out=array();
    foreach(array(1,6,12) as $m){
        $t=$terms[$m]??null;
        if(!is_array($t)||!is_int($t['discount_percent']??null)||$t['discount_percent']<0||$t['discount_percent']>100)return array();
        if($m===1&&$t['discount_percent']!==0)return array();
        $factor=$m*(100-$t['discount_percent']);
        foreach(array('starter','business') as $plan){
            if(!is_int($t[$plan.'_minor']??null)||$t[$plan.'_minor']<1||$t[$plan.'_minor']!==$prices[$plan]*$factor)return array();
        }
        $out[$m]=array('discount_percent'=>$t['discount_percent'],'starter_minor'=>$t['starter_minor'],'business_minor'=>$t['business_minor']);
    }
    return $out;
}
function cpchatbot_wp_rc13_term_cell($terms,$months,$plan){
    return isset($terms[$months])?'€'.number_format($terms[$months][$plan.'_minor']/100,2,'.',','):'See current offer';
}
function cpchatbot_wp_v15_plans(){
    $state=cpchatbot_wp_v2_state();$at=(int)($state['offer_prices_at']??0);
    $prices=$at>0&&$at<=time()&&time()-$at<=86400?cpchatbot_wp_rc4_prices($state['offer_prices']??null):array();
    $terms=$prices?cpchatbot_wp_rc13_terms($state['offer_terms']??null,$prices):array();
    $price_cells=array('€0',$prices?'€'.$prices['starter']:'See current offer',$prices?'€'.$prices['business']:'See current offer');
    $base=admin_url('options-general.php?page=cwebdesignp-ai-website-assistant');$view=cpchatbot_wp_query_choice('cp_plans',array('business','all'));
    ?><section class="cp15-upgrade" aria-labelledby="cp15-upgrade-title"><h2 id="cp15-upgrade-title">Grow your business with AI</h2><p><strong>Business · Recommended</strong> — no setup fee, more conversations and website synchronization every 4 hours.</p><div class="cp15-nav"><a class="button button-primary" href="<?php echo esc_url(add_query_arg('cp_plans','business',$base).'#cp15-plans'); ?>">Compare Business features</a><a class="button" href="<?php echo esc_url(add_query_arg('cp_plans','all',$base).'#cp15-plans'); ?>">Explore all plans &amp; features</a></div><p class="description"><a href="https://chat.cwebdesignp.com/index.php?cp_offer=1" target="_blank" rel="noopener noreferrer">View current subscription prices</a> · <a class="button" href="https://chat.cwebdesignp.com/index.php?cp_checkout=1&amp;plan=business" target="_blank" rel="noopener noreferrer">Open checkout preview</a>. Plan preview only. Online payments and automatic upgrades are not enabled yet.</p></section>
    <details class="cp15-section" id="cp15-plans" <?php if(in_array($view,array('business','all'),true))echo 'open'; ?>><summary>Compare plans</summary><?php if($prices): ?><p class="description">Catalogue prices last confirmed: <?php echo esc_html(gmdate('Y-m-d H:i',$at).' UTC'); ?>. <a href="https://chat.cwebdesignp.com/index.php?cp_offer=1">View current offer</a>.</p><?php else: ?><p class="description">Refresh verification status to retrieve the latest catalogue prices, or view the current offer.</p><?php endif; ?><?php if($view==='business'): ?><p><strong>Business selected for review.</strong> No order, payment or plan change has been created.</p><?php endif; ?><div class="cp15-table"><table class="widefat"><thead><tr><th>Feature</th><th>Free</th><th>Starter</th><th>Business</th></tr></thead><tbody><?php foreach(array('Monthly subscription'=>$price_cells,('Every 6 months'.($terms?' (save '.$terms[6]['discount_percent'].'%)':''))=>array('Free',cpchatbot_wp_rc13_term_cell($terms,6,'starter'),cpchatbot_wp_rc13_term_cell($terms,6,'business')),('Every 12 months'.($terms?' (save '.$terms[12]['discount_percent'].'%)':''))=>array('Free',cpchatbot_wp_rc13_term_cell($terms,12,'starter'),cpchatbot_wp_rc13_term_cell($terms,12,'business')),'Mandatory setup fee'=>array('€0','€0','€0'),'AI, updates & hosting included within plan limits'=>array('Yes','Yes','Yes'),'Pages per scan (maximum)'=>array('10','30','100'),'Monthly conversations'=>array('20','500','1,000'),'Monthly AI requests'=>array('100','3,000','8,000'),'Website updates'=>array('12h','8h','4h'),'AI, search & cards'=>array('Yes','Yes','Yes'),'Enquiries & email'=>array('Yes','Yes','Yes'),'Sales Desk & analytics'=>array('Yes','Yes','Yes')) as $label=>$cells): ?><tr><th scope="row"><?php echo esc_html($label); ?></th><?php foreach($cells as $cell): ?><td><?php echo esc_html($cell); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div><p class="description"><a href="https://chat.cwebdesignp.com/index.php?cp_checkout=1" target="_blank" rel="noopener noreferrer">Choose a plan and billing period</a>. Billing options: 1, 6 or 12 months, paid in advance when checkout is enabled. Usage allowances remain monthly; no rollover. AI usage is included within plan allowances. Pilot limits, approvals and actual server settings still apply. Final tax and support terms and payment setup are pending.</p></details><?php
}


// V10.5.1: local account-data controls. Never export private credentials or visitor data from this site.
function cpchatbot_wp_v1051_data_controls(){
    if(!current_user_can('manage_options'))return;
    ?> <details class="cp15-section"><summary>Privacy &amp; data controls</summary>
    <p>For hosted data access, export, correction or deletion, contact <a href="mailto:contact@cwebdesignp.com">contact@cwebdesignp.com</a> with your website domain and request type. Do not send your private key or verification codes. Use Sales Desk to delete individual enquiries where available.</p>
    <p>WordPress Tools &gt; Export Personal Data can export the local registration email and website origin associated with a verified request. It does not export hosted enquiries or private credentials.</p>
    <p>Before clearing local settings, disable the public widget, recurring scans and enquiry collection. Clearing settings cannot cancel remote scanning or erase hosted records. Save your private access information securely if you intend to reconnect.</p>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="cpchatbot_wp_v1051_clear_local"><?php wp_nonce_field('cpchatbot_wp_v1051_clear_local'); ?>
    <p><label><input type="checkbox" name="confirm" value="1" required> I understand this removes the local connection and settings only, may require recovery to reconnect, and authorizes a final server status check for my Free account.</label></p>
    <?php submit_button('Clear local CP ChatBot settings','secondary'); ?></form></details><?php
}
add_action('admin_post_cpchatbot_wp_v1051_clear_local',function(){
    $fields=cpchatbot_wp_v2_guard('cpchatbot_wp_v1051_clear_local');
    if((cpchatbot_wp_form_field($fields,'confirm'))!=='1')cpchatbot_wp_v2_finish(false,'Confirmation required.');
    $s=cpchatbot_wp_v2_state();$f=is_array($s['free_setup']??null)?$s['free_setup']:array();$o=get_option('cpchatbot_wp_options',array());
    if(!empty($o['enabled'])||!empty($s['free_local_enabled'])||!empty($f['widget_enabled'])||!empty($f['auto_sync']['enabled'])||!empty($f['lead_enabled']))cpchatbot_wp_v2_finish(false,'Disable the widget and hosted features and refresh status before clearing local settings.');
    if(!empty($s['secret'])&&($s['status']??'')==='verified'){
        if(($s['origin']??'')!==cpchatbot_wp_beta_origin())cpchatbot_wp_v2_finish(false,'Domain changed; contact support before clearing settings.');
        $r=cpchatbot_wp_v2_request('status',array('secret'=>$s['secret'],'origin'=>$s['origin']));
        if(empty($r['ok']))cpchatbot_wp_v2_finish(false,'Hosted status could not be confirmed. Local settings retained; contact support if necessary.');
        cpchatbot_wp_v2_apply($s,$r);$remote=$r['free_setup']??array();
        if(!empty($remote['widget_enabled'])||!empty($remote['auto_sync']['enabled'])||!empty($remote['lead_enabled']))cpchatbot_wp_v2_finish(false,'Hosted features remain enabled. Disable them before clearing local settings.');
    }
    foreach(array('cpchatbot_wp_options','cpchatbot_wp_v2_registration','cpchatbot_wp_design_v6','cpchatbot_wp_recovery145') as $key)delete_option($key);
    delete_transient('cpchatbot_wp_v4_preview_'.get_current_user_id());
    cpchatbot_wp_v2_finish(true,'Local settings cleared. Hosted data was not deleted; contact support for hosted account closure.');
});
add_filter('wp_privacy_personal_data_exporters',function($exporters){
    $exporters['cp-chatbot']=array('exporter_friendly_name'=>__('CP ChatBot local registration','cwebdesignp-ai-website-assistant'),'callback'=>'cpchatbot_wp_v1051_export');return $exporters;
});
function cpchatbot_wp_v1051_export($email_address,$page=1){
    $s=cpchatbot_wp_v2_state();$email=$s['email']??'';
    if((int)$page!==1||!is_string($email)||$email===''||strcasecmp($email,$email_address)!==0)return array('data'=>array(),'done'=>true);
    return array('data'=>array(array('group_id'=>'cp-chatbot','group_label'=>__('CP ChatBot local registration','cwebdesignp-ai-website-assistant'),'item_id'=>'cpchatbot-local-registration','data'=>array(array('name'=>__('Registration email','cwebdesignp-ai-website-assistant'),'value'=>$email),array('name'=>__('Website origin','cwebdesignp-ai-website-assistant'),'value'=>is_string($s['origin']??null)?$s['origin']:'')))),'done'=>true);
}
add_filter('wp_privacy_personal_data_erasers',function($erasers){
    $erasers['cp-chatbot']=array('eraser_friendly_name'=>__('CP ChatBot local registration','cwebdesignp-ai-website-assistant'),'callback'=>'cpchatbot_wp_v1051_erase');return $erasers;
});
function cpchatbot_wp_v1051_erase($email_address,$page=1){
    $s=cpchatbot_wp_v2_state();$email=$s['email']??'';$match=(int)$page===1&&is_string($email)&&$email!==''&&strcasecmp($email,$email_address)===0;
    return array('items_removed'=>false,'items_retained'=>$match,'messages'=> $match?array(__('CP ChatBot registration is retained to avoid breaking the connection. An administrator can clear local settings in Cwebdesignp AI Website Assistant > Privacy & data controls after disabling the service. Contact contact@cwebdesignp.com to request hosted data deletion.','cwebdesignp-ai-website-assistant')):array(),'done'=>true);
}
