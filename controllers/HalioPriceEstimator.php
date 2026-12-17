<?php

class HalioPriceEstimator {



  

  public function __construct() {

    global $CCpu , $Main , $db, $templates,$pageData,$defaultLinks,$Db;

    $this->cdb=$Db;

    $this->global = $GLOBALS['ar_define_settings'];

  }

  public function new_ajax_request() {

    

    echo json_encode($this->estimate_price($_POST));

    die();

  }



  /**

   * [estimate_price description]

   * @param  array    $options

   * @param  integer  $options['vehicle_id']

   * @param  integer  $options['distance_in_meters']

   * @param  string   $options['occupants']

   * @param  integer  $options['duration']           in seconds

   * @param  string   $options['pick_up_time']       in datetime format

   * @param  string   $options['starting_coords']['lat']

   * @param  string   $options['starting_coords']['long']

   * @param  string   $options['destination_coords']['lat']

   * @param  string   $options['destination_coords']['long']

   * @return JSON Object

   */

  public function estimate_price($options = array()) {

    $vehicle_table = 'ws_package';

    $conditions_table ='city_boundaries';





    $vehicle = $this->cdb->getone("SELECT * FROM $vehicle_table WHERE id = " . $options['vehicle_id'] . ";");

    $can_book = true;

    $return_message = '';



    $times = array(

      'pick_up_time' => $options['pick_up_time']

    );

    $pick_up_datetime = DateTime::createFromFormat("d/m/Y H:i:s",$options['pick_up_time']);
    $customer_start = $pick_up_datetime->getTimestamp();
    $customer_end_time_Booking = strtotime("now") + 7200 ;


    $distance_in_meters = intval($options['distance_in_meters']);



    $distance = $distance_in_meters * 0.001;



    $starting_x = $options['starting_coords']['lat'];

    $starting_y = $options['starting_coords']['long'];

    $ending_x = $options['destination_coords']['lat'];

    $ending_y = $options['destination_coords']['long'];

    // echo $starting_x;

    // echo $starting_y;

    // echo $ending_x;

    // echo $ending_y;die;

    if ( !empty($options['return_pick_up_time']) ) {

      $times['return_pick_up_time'] = $options['return_pick_up_time'];

    }


    // Check that fare is between max and min distance if it applies

    if (

      $GLOBALS['ar_define_settings']['enforce_minimum_distance'] &&

      $distance < floatval($GLOBALS['ar_define_settings']['minimum_distance'])

    ) {

      return array(

        'price' => 0,

        'message' => 'Sorry, Something Wrong, when you start type your address,choose your address from the list.',

        'can_book' => false

      );

    } elseif (

      $GLOBALS['ar_define_settings']['enforce_maximum_distance'] &&

      $distance > floatval($GLOBALS['ar_define_settings']['maximum_distance'])

    ) {

      return array(

        'price' => 0,

        'message' => 'Sorry, this job is too long, we do not accept jobs of this distance.',

        'can_book' => false

      );

    }elseif(
      $customer_start < $customer_end_time_Booking
    ){
      return array(

        'price' => 0,

        'message' => 'Sorry, You Can book for after two hours.',

        'can_book' => false

      );
    }

   






    // Starting fare

    $total_fare = $vehicle['minimum_price'];



    // Cost per minute

    $duration = $options['duration'] / 60;

    $total_fare += $duration * $vehicle['price_min'];



    // Cost per unit distance (mile or kilometer)

    $total_fare += $distance * $vehicle['price_km'];



    // echo "SELECT * FROM `" . $conditions_table . "`

    //   WHERE

    //     `active` = '1' AND

    //     (`vechle_id` = " . $options['vehicle_id'] . " OR `vechle_id` = 0)";die;

    $polygon_pricing_conditions = $this->cdb->getall(

      "SELECT * FROM `" . $conditions_table . "`

      WHERE

        `active` = '1' AND

        (`vechle_id` = " . $options['vehicle_id'] . " OR `vechle_id` = 0)"

    );

    // print_r($polygon_pricing_conditions);die;

    // This needs to be run 2nd to last as it holds the rules with fixed prices

    // The one-way/return check is run last

    if ( !empty($polygon_pricing_conditions) ) {

      foreach ($polygon_pricing_conditions as $polygon_pricing_condition) {

        $pu_x_coords = $pu_y_coords = $do_x_coords = $do_y_coords = array();



        $pickupPath = explode('|', $polygon_pricing_condition['pickpath']);

        $dopPath = explode('|', $polygon_pricing_condition['droppath']);

        // print_r($pickupPath);die;

              // $eachArray = explode(',',$path[$i]);

              //         // print_r($eachArray);die;

              //         array_push($puFormattedCoords, [

              // 'lat' => explode(',',$path[$i])[0],

              // 'lng' => explode(',',$path[$i])[1]



        foreach ($pickupPath as $key => $ppath) {

          $pilanlng = explode(',',$ppath);

          array_push($pu_x_coords, $pilanlng[0]);

          array_push($pu_y_coords, $pilanlng[1]);

        }



        foreach ($dopPath as $key => $dpath) {

          $dolanlng = explode(',',$dpath);

          array_push($do_x_coords, $dolanlng[0]);

          array_push($do_y_coords, $dolanlng[1]);

        }



        $pu_polygon_sides = count($pickupPath);

        $do_polygon_sides = count($dopPath);



        // Condition only applies in one direction

        if ($polygon_pricing_condition['one_way_or_both'] == 'one_way') {



          // Customer can be picked up anywhere OR is picked up within defined area for condition

          // AND

          // Customer can be dropped off anywhere OR is dropped off within defined area for condition

          if ($this->is_point_in_polygon($pu_polygon_sides, $pu_x_coords, $pu_y_coords, $starting_x, $starting_y) &&

            ($this->is_point_in_polygon($do_polygon_sides, $do_x_coords, $do_y_coords, $ending_x, $ending_y))

          ) {

              // echo "one_way".$polygon_pricing_condition['id'];

              $total_fare = $polygon_pricing_condition['fixed_price'];

          }

        } elseif ($polygon_pricing_condition['one_way_or_both'] == 'each_way') {



          //   Customer can be picked up anywhere OR is picked up within defined pickup area for condition

          //   AND

          //   Customer can be dropped off anywhere OR is dropped off within defined dropoff area for condition

          // OR

          //   Customer can be picked up anywhere OR is picked up within defined dropoff area for condition

          //   AND

          //   Customer can be dropped off anywhere OR is dropped off within defined pickup area for condition

          if (

            (

              ($this->is_point_in_polygon($pu_polygon_sides, $pu_x_coords, $pu_y_coords, $starting_x, $starting_y)) &&

              ($this->is_point_in_polygon($do_polygon_sides, $do_x_coords, $do_y_coords, $ending_x, $ending_y))

            ) || (

              ($this->is_point_in_polygon($do_polygon_sides, $do_x_coords, $do_y_coords, $starting_x, $starting_y)) &&

              ($this->is_point_in_polygon($pu_polygon_sides, $pu_x_coords, $pu_y_coords, $ending_x, $ending_y))

            )

          ) {

              // echo "each_way".$polygon_pricing_condition['id'];

              $total_fare = $polygon_pricing_condition['fixed_price'];

          }

        }

      }

    }



    if ( $options['journey_direction'] == 'return' ) {

      if ( $this->global['return_fare_multiplier'] ) {

        $direction_multiplier = floatval($this->global['return_fare_multiplier']);

      } else {

        $direction_multiplier = 2;

      }

    } else {

      $direction_multiplier = 1;

    }



    $total_fare *= $direction_multiplier;



    // Check for maximum fare

    if (

      $this->global['enforce_maximum_fare'] &&

      $total_fare > floatval($this->global['maximum_fare'])

    ) {

      $total_fare = money_format('%i', $this->global['maximum_fare']);

    }



    // Check for minimum fare

    if (

      $total_fare < floatval($this->global['minimum_fare'])

    ) {

      $total_fare = money_format('%i', $this->global['minimum_fare']);

    }



    $this->price_format($total_fare);



    return array(

      'price' => $total_fare,

      'message' => $return_message,

      'can_book' => $can_book

    );

  }





  function is_point_in_polygon($polySides, $polyX, $polyY, $x, $y) {

    $j = $polySides - 1;

    $oddNodes = 0;



    for ($i = 0; $i < $polySides; $i++) {

      if ( ($polyY[$i] < $y && $polyY[$j] >= $y) || ($polyY[$j] < $y && $polyY[$i] >= $y) ) {

        if ( $polyX[$i] + ($y - $polyY[$i]) / ($polyY[$j] - $polyY[$i]) * ($polyX[$j] - $polyX[$i]) < $x ) {

          $oddNodes = !$oddNodes;

        }

      }



      $j = $i;

    }



    return $oddNodes;

  }





  function price_format($price)

  { 

    if(isset($_SESSION['currency']) && $_SESSION['currency']=='CHF'){

      $price = $price*$GLOBALS['ar_define_settings']['EUR_CHF'];

    }

    if(isset($_SESSION['currency']) && $_SESSION['currency']=='USD'){

      $price = $price*$GLOBALS['ar_define_settings']['EUR_USD'];

    }

    if(isset($_SESSION['currency']) && $_SESSION['currency']=='EUR'){

      $price = $price*$GLOBALS['ar_define_settings']['EUR_GBP'];

    }

    $price = (float)$price;

    $price = Round($price*20)/20;

    return $price;

  }



}

