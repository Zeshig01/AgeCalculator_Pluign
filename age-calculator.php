<?php
/*
Plugin Name: Age Calculator
Plugin URI: https://example.com
Description: A simple and stylish Age Calculator plugin with shortcode [age_calculator].
Version: 1.0
Author: Your Name
Author URI: https://example.com
License: GPL2
*/

if (!defined('ABSPATH')) exit; // Exit if accessed directly

// Shortcode Register
function ac_age_calculator_shortcode() {
    ob_start(); ?>
    
    <div id="age-calculator" style="max-width:400px;margin:20px auto;padding:20px;border:1px solid #ddd;border-radius:8px;box-shadow:0px 2px 10px rgba(0,0,0,0.1);">
        <h3 style="text-align:center;color:#333;">Age Calculator</h3>
        <form id="ageCalcForm">
            <label for="dob">Enter Your Date of Birth:</label>
            <input type="date" id="dob" name="dob" required style="width:100%;padding:10px;margin:10px 0;border:1px solid #ccc;border-radius:5px;">
            <button type="submit" style="width:100%;padding:10px;background:#0073aa;color:#fff;border:none;border-radius:5px;cursor:pointer;">Calculate Age</button>
        </form>
        <div id="ageResult" style="margin-top:15px;text-align:center;font-size:16px;font-weight:bold;color:#0073aa;"></div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function(){
        document.getElementById("ageCalcForm").addEventListener("submit", function(e){
            e.preventDefault();
            let dob = document.getElementById("dob").value;
            if(!dob) return;
            
            let birthDate = new Date(dob);
            let today = new Date();

            let ageYears = today.getFullYear() - birthDate.getFullYear();
            let ageMonths = today.getMonth() - birthDate.getMonth();
            let ageDays = today.getDate() - birthDate.getDate();

            if(ageDays < 0){
                ageMonths--;
                let prevMonth = new Date(today.getFullYear(), today.getMonth(), 0);
                ageDays += prevMonth.getDate();
            }

            if(ageMonths < 0){
                ageYears--;
                ageMonths += 12;
            }

            document.getElementById("ageResult").innerText = 
                "Your Age is " + ageYears + " Years, " + ageMonths + " Months, " + ageDays + " Days.";
        });
    });
    </script>

    <?php
    return ob_get_clean();
}
add_shortcode('age_calculator', 'ac_age_calculator_shortcode');
