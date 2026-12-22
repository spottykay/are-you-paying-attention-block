<?php

/*
Plugin Name: Are You Paying Attention Quiz
Description: Give your readers a multiple choice question.
Version: 1.0
Author: David
Author URI: https://caniondigitals.com/


*/

if(!defined('ABSPATH')) exit; //this prevents people from trigerring our code by the url 



class areYouPayingAttention{
function __construct(){

//executes when the editor screen is loaded
add_action('init', array($this, 'adminAssets'));

}

function adminAssets(){

    wp_register_style('quizeditcss', plugin_dir_url(__FILE__) . 'build/index.css', array('dashicons'));



    //this line lets you load the converted jsx to js in your project. 
    //after running the npm run start, you will see the converted javascript file in build folder, use this to point to that js so it can work in your project
    wp_register_script('ournewblocktype', plugin_dir_url(__FILE__) . 'build/index.js', array('wp-blocks', 'wp-element', 'wp-editor'));

    register_block_type(__DIR__, array(
        //'editor_script' => 'ournewblocktype',
       // 'editor_style' => 'quizeditcss',//these are not needed once we have our block.json created
        'render_callback' => array($this, 'theHTML')
    ));
    }


function theHTML($attributes){
// if(!is_admin()){
//     wp_enqueue_script('attentionFrontend', plugin_dir_url(__FILE__) . 'build/frontend.js', array('wp-element'));
//     // wp_enqueue_style('attentionFrontendStyles', plugin_dir_url(__FILE__) . 'build/frontend.css');

// }

   ob_start(); ?>
<div class="paying-attention-update-me"> <pre style="display: none;"> <?php echo wp_json_encode($attributes); ?></pre></div>



 <?php return ob_get_clean();
   
}



}

$areYouPayingAttention = new areYouPayingAttention();