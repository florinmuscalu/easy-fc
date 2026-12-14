<?php
/*
Plugin Name: Easy Flashcards
Description: Easily integrate flashcards in your posts and pages
Version: 2.1.0
Author: Florin Muscalu
Author URI: https://github.com/florinmuscalu
Plugin URI: https://github.com/florinmuscalu/easy-fc
License: MIT License
License URI: http://opensource.org/licenses/MIT

Easy Flashcards
Copyright (C) 2020, Florin Muscalu - florin.muscalu@gmail.com

Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the "Software"), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
*/
 
function easyfc_scripts(){
	wp_enqueue_script('easyfc-script',plugins_url('easyfc.js' , __FILE__ ), array(), '2.1.0' );

    $scriptData = array(
        'easyfc_questions_text' => get_option('easyfc_questions_text'),
		'easyfc_question_text' => get_option('easyfc_question_text'),
		'easyfc_correct_answers_text' => get_option('easyfc_correct_answers_text'),
		'easyfc_correct_all_text' => get_option('easyfc_correct_all_text'),
		'easyfc_correct_answers_text2' => get_option('easyfc_correct_answers_text2'),
		'easyfc_questions_total' => get_option('easyfc_questions_total'),
		'easyfc_front_textsize' => get_option('easyfc_front_textsize'),
		'easyfc_back_textsize' => get_option('easyfc_back_textsize'),
		'easyfc_latest_try' => get_option('easyfc_latest_try'),
		'easyfc_correct_latest' => get_option('easyfc_correct_latest'),
    );
    wp_localize_script('easyfc-script', 'fc_options', $scriptData);
	
	wp_register_style( 'easyfc-style', plugins_url('easyfc.css', __FILE__), array(), '2.1.0' );
	wp_enqueue_style( 'easyfc-style' );
}

// JavaScript literal that is safe inside an inline <script> block
function easyfc_js($value){
	return wp_json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP);
}

function easyfc_error($message){
	return '<p class="easyfc_error">Easy Flashcards: ' . esc_html($message) . '</p>';
}

// Loads a deck file. The file must be inside the WordPress uploads folder.
function easyfc_load_cards($file){
	$path = realpath($file);
	$uploads = realpath(wp_upload_dir()['basedir']);
	if ($path === false || $uploads === false || !is_file($path) || strpos($path, $uploads . DIRECTORY_SEPARATOR) !== 0) {
		throw new Exception('file not found in the uploads folder: ' . $file);
	}

	$json = json_decode(file_get_contents($path), true);
	if (!is_array($json) || count($json) == 0) {
		throw new Exception('file is not a valid deck: ' . $file);
	}

	$cards = [];
	foreach ($json as $k => $v) {
		if (!isset($v['q'], $v['a']) || !is_scalar($v['q']) || !is_scalar($v['a'])) {
			throw new Exception('card "' . $k . '" needs "q" and "a" texts');
		}
		$cards[] = [
			// cards may contain HTML, but no scripts
			'q' => wp_kses_post((string) $v['q']),
			'a' => wp_kses_post((string) $v['a']),
			'font_front' => absint(isset($v['font_front']) ? $v['font_front'] : get_option('easyfc_front_textsize')),
			'font_back' => absint(isset($v['font_back']) ? $v['font_back'] : get_option('easyfc_back_textsize')),
			'height' => absint(isset($v['height']) ? $v['height'] : 200),
			'correct' => 0,
		];
	}
	return $cards;
}

function easyfc_build($atts,$content=null){
	$atts = shortcode_atts(array('title' => '', 'file' => ''), $atts);
	// the title ends up in innerHTML on the client, so no tags allowed
	$title = sanitize_text_field($atts['title']);

	try {
		$cards = easyfc_load_cards($atts['file']);
	} catch (Exception $e) {
		return easyfc_error($e->getMessage());
	}

	$ret ='<script type="text/javascript">';
	$ret = $ret . 'fc_instance++;';
	$ret = $ret . 'fc_sets.push(new fc_deck(fc_instance,' . easyfc_js($title) . '));';
	$ret = $ret . 'fc_sets[fc_instance].amount = ' . count($cards) . ';';
	$ret = $ret . 'fc_sets[fc_instance].cards = ' . easyfc_js($cards) . ';';
	$ret = $ret . '</script>';
	$ret = $ret . '
	<div id="fc_start" class="flashcard_start">
		<button id="fc_start_btn" class="flashcart_btn_start">
			<script type="text/javascript">
				document.write(fc_setStartBtnText(fc_sets[fc_instance].title, fc_sets[fc_instance].amount, fc_latestText(fc_sets[fc_instance].title)));
			</script>
		</button>
	</div>
	<div id="fc_main" class="flashcard_main">
		<div class="flashcard_header">' . esc_html($title) . '</div>
		<div id="fc_flip" class="flipCard"> 
  			<div id="fc_content" class="card" role="button" tabindex="0"> 
    			<div id="fc_content_front" class="side front" tabindex="-1"></div> 
    			<div id="fc_content_back" class="side back" tabindex="-1"></div> 
  			</div> 
		</div> 
		
		<div id="fc_footer" class="flashcard_footer"></div>
		<div class="flashcard_buttons">
			<button id="fc_btn_corect" class="flashcard_btn_correct" >' . esc_html(get_option('easyfc_correct_btn')) . '</button>
			<button id="fc_btn_gresit" class="flashcard_btn_wrong" >' . esc_html(get_option('easyfc_wrong_btn')) . '</button>
			<button id="fc_btn_reset" class="flashcard_btn_reset" style="align:left">' . esc_html(get_option('easyfc_reset_btn')) . '</button>
		</div>
	</div>
	
	<div id="fc_finish" class="flashcard_finish" style="display:none">
		<h3>' . esc_html($title) . '</h3>
		<p id="fc_message"></p>
		<div id="fc_repeat">
			<p>' . esc_html(get_option('easyfc_repeat_wrong_text')) . '</p>
			<div>
				<button id="fc_repeat_btn" class="flashcard_btn_yes">' . esc_html(get_option('easyfc_yes_btn')) . '</button>
				<button id="fc_repeat_btn_nu_" class="flashcard_btn_no">' . esc_html(get_option('easyfc_no_btn')) . '</button>
			</div>
		</div>
		<div id="fc_repeat_test">
			<p>' . esc_html(get_option('easyfc_repeat_all_text')) . '</p>
			<div>
				<button id="fc_repeat_test_btn" class="flashcard_btn_yes">' . esc_html(get_option('easyfc_yes_btn')) . '</button>
				<button id="fc_repeat_btn_nu1_" class="flashcard_btn_no">' . esc_html(get_option('easyfc_no_btn')) . '</button>
			</div>
		</div>
	</div>
	 
	<script type="text/javascript">
		fc_sets[fc_instance].fc_setDivs();
	</script>';
	return $ret;
}

	if (! is_admin() ) {
		add_action( 'wp_enqueue_scripts', 'easyfc_scripts' );
		add_shortcode("easyfc", "easyfc_build");
	}
	add_action( 'init', 'easyfc_set_default_options' );
	add_action( 'admin_menu', 'easy_fc_info_menu' );  
 
	function easyfc_set_default_options() {
    	if (get_option('easyfc_correct_btn', '1') == '1') update_option('easyfc_correct_btn', 'Correct');
		if (get_option('easyfc_wrong_btn', '1') == '1') update_option('easyfc_wrong_btn', 'Wrong');
		if (get_option('easyfc_reset_btn', '1') == '1') update_option('easyfc_reset_btn', 'Reset');
		if (get_option('easyfc_questions_text', '1') == '1') update_option('easyfc_questions_text', 'questions');
		if (get_option('easyfc_yes_btn', '1') == '1') update_option('easyfc_yes_btn', 'Yes');
		if (get_option('easyfc_no_btn', '1') == '1') update_option('easyfc_no_btn', 'No');
		if (get_option('easyfc_question_text', '1') == '1') update_option('easyfc_question_text', 'Question');
		if (get_option('easyfc_correct_answers_text', '1') == '1') update_option('easyfc_correct_answers_text', 'Correct answers');
		if (get_option('easyfc_correct_all_text', '1') == '1') update_option('easyfc_correct_all_text', 'all the questions');
		if (get_option('easyfc_repeat_all_text', '1') == '1') update_option('easyfc_repeat_all_text', 'Do you want to repeat the test?');
		if (get_option('easyfc_repeat_wrong_text', '1') == '1') update_option('easyfc_repeat_wrong_text', 'Do you want to repeat the questions you answered incorrectly?');
		if (get_option('easyfc_correct_answers_text2', '1') == '1') update_option('easyfc_correct_answers_text2', 'You correctly answered');
		if (get_option('easyfc_questions_total', '1') == '1') update_option('easyfc_questions_total', 'questions out of');
		if (get_option('easyfc_front_textsize', '1') == '1') update_option('easyfc_front_textsize', '32');
		if (get_option('easyfc_back_textsize', '1') == '1') update_option('easyfc_back_textsize', '32');
		if (get_option('easyfc_latest_try', '1') == '1') update_option('easyfc_latest_try', 'Latest try');
		if (get_option('easyfc_correct_latest', '1') == '1') update_option('easyfc_correct_latest', 'correct answers');
     }

	function easy_fc_info_menu(){    
		$page_title = 'Easy Flashcards Options';   
		$menu_title = 'Easy Flashcards';   
		$capability = 'manage_options';   
		$menu_slug  = 'easy-fc-settings';   
		$function   = 'easy_fc_info_page';   
		$icon_url   = 'dashicons-media-code';   
		$position   = 4;    
		add_menu_page( $page_title, $menu_title, $capability, $menu_slug, $function, $icon_url, $position ); 
		add_action( 'admin_init', 'update_easy_fc_info' );
	} 
	
	function update_easy_fc_info() {
		$args = array('type' => 'string', 'default' => "Correct");
		register_setting( 'easyfc-settings', 'easyfc_correct_btn', $args); 
		
		$args = array('type' => 'string', 'default' => "Wrong");
		register_setting( 'easyfc-settings', 'easyfc_wrong_btn', $args ); 
		
		$args = array('type' => 'string', 'default' => "Reset");
		register_setting( 'easyfc-settings', 'easyfc_reset_btn', $args ); 
		
		$args = array('type' => 'string', 'default' => "questions");
		register_setting( 'easyfc-settings', 'easyfc_questions_text', $args ); 
			
		$args = array('type' => 'string', 'default' => "Yes");
		register_setting( 'easyfc-settings', 'easyfc_yes_btn', $args ); 
		
		$args = array('type' => 'string', 'default' => "No");
		register_setting( 'easyfc-settings', 'easyfc_no_btn', $args ); 
		
		$args = array('type' => 'string', 'default' => "Question");
		register_setting( 'easyfc-settings', 'easyfc_question_text', $args ); 
		
		$args = array('type' => 'string', 'default' => "Correct answers");
		register_setting( 'easyfc-settings', 'easyfc_correct_answers_text', $args ); 
		
		$args = array('type' => 'string', 'default' => "all the questions");
		register_setting( 'easyfc-settings', 'easyfc_correct_all_text', $args ); 
		
		$args = array('type' => 'string', 'default' => "Do you want to repeat the test?");
		register_setting( 'easyfc-settings', 'easyfc_repeat_all_text', $args ); 
		
		$args = array('type' => 'string', 'default' => "Do you want to repeat the questions you answered incorrectly?");
		register_setting( 'easyfc-settings', 'easyfc_repeat_wrong_text', $args ); 
		
		$args = array('type' => 'string', 'default' => "You correctly answered");
		register_setting( 'easyfc-settings', 'easyfc_correct_answers_text2', $args ); 
		
		$args = array('type' => 'string', 'default' => "questions out of");
		register_setting( 'easyfc-settings', 'easyfc_questions_total', $args ); 
		
		$args = array('type' => 'integer', 'default' => 32);
		register_setting( 'easyfc-settings', 'easyfc_front_textsize', $args ); 
		
		$args = array('type' => 'integer', 'default' => 32);
		register_setting( 'easyfc-settings', 'easyfc_back_textsize', $args ); 
		
		$args = array('type' => 'string', 'default' => 'Latest try');
		register_setting( 'easyfc-settings', 'easyfc_latest_try', $args );
		
		$args = array('type' => 'string', 'default' => 'correct answers');
		register_setting( 'easyfc-settings', 'easyfc_correct_latest', $args );
	}

	function easy_fc_info_page(){ 
		?>  <h1>Easy fc options:</h1> 
			<form method="post" action="options.php">     
				<?php settings_fields( 'easyfc-settings' ); ?>     
				<?php do_settings_sections( 'easyfc-settings' ); ?>     
				<table class="form-table">       
					<tr valign="top">       
						<th scope="row" style="width:300px">Correct button text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_correct_btn" value="<?php echo esc_attr( get_option( 'easyfc_correct_btn' ) ); ?>"/></td>       
					</tr>     
					<tr valign="top">       
						<th scope="row" style="width:300px">Wrong button text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_wrong_btn" value="<?php echo esc_attr( get_option( 'easyfc_wrong_btn' ) ); ?>"/></td>       
					</tr>     
					<tr valign="top">       
						<th scope="row" style="width:300px">Reset button text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_reset_btn" value="<?php echo esc_attr( get_option( 'easyfc_reset_btn' ) ); ?>"/></td>       
					</tr>     
					<tr valign="top">       
						<th scope="row" style="width:300px">Yes button text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_yes_btn" value="<?php echo esc_attr( get_option( 'easyfc_yes_btn' ) ); ?>"/></td>       
					</tr>     
					<tr valign="top">       
						<th scope="row" style="width:300px">No button text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_no_btn" value="<?php echo esc_attr( get_option( 'easyfc_no_btn' ) ); ?>"/></td>       
					</tr>     
					<tr valign="top">       
						<th scope="row" style="width:300px">"questions" text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_questions_text" value="<?php echo esc_attr( get_option( 'easyfc_questions_text' ) ); ?>"/></td>       
					</tr>     	
					<tr valign="top">       
						<th scope="row" style="width:300px">Bottom question counter text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_question_text" value="<?php echo esc_attr( get_option( 'easyfc_question_text' ) ); ?>"/></td>       
					</tr>    
					<tr valign="top">       
						<th scope="row" style="width:300px">Bottom correct answers text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_correct_answers_text" value="<?php echo esc_attr( get_option( 'easyfc_correct_answers_text' ) ); ?>"/></td>       
					</tr>  
					<tr valign="top">       
						<th scope="row" style="width:300px">"Do you want to repeat the test?" text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_repeat_all_text" value="<?php echo esc_attr( get_option( 'easyfc_repeat_all_text' ) ); ?>"/></td>       
					</tr>
					<tr valign="top">       
						<th scope="row" style="width:300px">"Do you want to repeat the questions you answered incorrectly?" text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_repeat_wrong_text" value="<?php echo esc_attr( get_option( 'easyfc_repeat_wrong_text' ) ); ?>"/></td>       
					</tr>
					<tr valign="top">       
						<th scope="row" style="width:300px">"You correctly answered" message text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_correct_answers_text2" value="<?php echo esc_attr( get_option( 'easyfc_correct_answers_text2' ) ); ?>"/></td>       
					</tr>
					<tr valign="top">       
						<th scope="row" style="width:300px">"all the questions" message text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_correct_all_text" value="<?php echo esc_attr( get_option( 'easyfc_correct_all_text' ) ); ?>"/></td>       
					</tr>
					<tr valign="top">       
						<th scope="row" style="width:300px">"questions out of" message text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_questions_total" value="<?php echo esc_attr( get_option( 'easyfc_questions_total' ) ); ?>"/></td>       
					</tr>
					<tr valign="top">       
						<th scope="row" style="width:300px">Front card text size:</th>       
						<td> <input type="text" style="width:50px" name="easyfc_front_textsize" value="<?php echo esc_attr( get_option( 'easyfc_front_textsize' ) ); ?>"/></td>       
					</tr>
					<tr valign="top">       
						<th scope="row" style="width:300px">Back card text size:</th>       
						<td> <input type="text" style="width:50px" name="easyfc_back_textsize" value="<?php echo esc_attr( get_option( 'easyfc_back_textsize' ) ); ?>"/></td>       
					</tr>
					<tr valign="top">       
						<th scope="row" style="width:300px">"Latest try" text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_latest_try" value="<?php echo esc_attr( get_option( 'easyfc_latest_try' ) ); ?>"/></td>       
					</tr>
					<tr valign="top">       
						<th scope="row" style="width:300px">"correct answers" text:</th>       
						<td> <input type="text" style="width:400px" name="easyfc_correct_latest" value="<?php echo esc_attr( get_option( 'easyfc_correct_latest' ) ); ?>"/></td>       
					</tr>
				</table>     
				<?php submit_button(); ?>   </form>  
		<?php 
	}
?>
