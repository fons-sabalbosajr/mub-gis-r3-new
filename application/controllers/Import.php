<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Import extends CI_Controller {

	public function __construct()
	{
        parent::__construct();
        //$this->load->model('Import_model');
	}

    public function testdate() {
        echo date("m/d/Y", strtotime("00/00/000"));
    }

    public function nature_business() {

        // csv path
        define('CSV_PATH',"C:\\xampp\\htdocs\\avinnovz\\icimesr3\\documents\\");

        // filename
        $csv_file = CSV_PATH . "nature_business.csv"; 
        
        if (($csvFile = fopen($csv_file, "r")) !== FALSE) {
            
            //read first line
            if(!feof($csvFile)) { 
                $handler = fgetcsv($csvFile);
            }
            $firstline = false;

            //parse data from csv file line by line
            while(($line = fgetcsv($csvFile)) !== FALSE){
                $line = array_map("utf8_encode", $line);
                    $subtype_code = $line[1];
                    $subtype_id = $this->Import_model->get_nb_subtype_id(array($subtype_code))[0]->id;
                   
                    $data = [
                            'type_id'                 => $line[0],
                            'subtype_id'              => $subtype_id,
                            'specific_subtype_code'   => $line[2],
                            'specific_subtype'        => $line[3]
                    ];
                    $result = $this->Import_model->save_nb($data);
            }
            //close opened csv file
            fclose($csvFile);
        }
    }

    public function establishment() {

        // csv path
        define('CSV_PATH',"C:\\xampp\\htdocs\\avinnovz\\icimesr3\\documents\\");

        // filename
        $csv_file = CSV_PATH . "establishment.csv"; 
        
        if (($csvFile = fopen($csv_file, "r")) !== FALSE) {
            
            //read first line
            if(!feof($csvFile)) { 
                $handler = fgetcsv($csvFile);
            }
            $firstline = false;

            $nature_business = 1;
            //parse data from csv file line by line
            while(($line = fgetcsv($csvFile)) !== FALSE){
                $line = array_map("utf8_encode", $line);
                    $province = $line[3];
                    $municipality = $line[2];
                    $province_id = $this->Import_model->get_province_id(trim($province));
                    $municipality_id = $this->Import_model->get_municipality_id(trim($municipality));
                   
                    $data = [
                            'name'                  => $line[0],
                            'province'              => ($province_id) ? $province_id[0]->id : null,
                            'municipality'          => ($municipality_id) ? $municipality_id[0]->id : null,
                            'barangay'              => $line[1],
                            'nature_business'       => $nature_business
                    ];
                    $nature_business++;
                    $result = $this->Import_model->add_establishment($data);
            }
            //close opened csv file
            fclose($csvFile);
        }
    }

    public function establishment_new() {

        // csv path
        define('CSV_PATH',"C:\\xampp\\htdocs\\avinnovz\\icimesr3\\documents\\");

        // filename
        $csv_file = CSV_PATH . "establishment_new.csv"; 
        header('Content-Encoding: UTF-8');

        if (($csvFile = fopen($csv_file, "r")) !== FALSE) {
            
            //read first line
            if(!feof($csvFile)) { 
                $handler = fgetcsv($csvFile);
            }
            $firstline = false;

            //parse data from csv file line by line
            while(($line = fgetcsv($csvFile)) !== FALSE){
                $line = array_map("utf8_encode", $line);
                $establisment = ucwords($line[5]);
                $establisment = ucwords(strtolower(trim($establisment)));
                $province = $line[9];
                $municipality = $line[8];
                $province_id = $this->Import_model->get_province_id(trim($province));
                $municipality_id = $this->Import_model->get_municipality_id(trim(utf8_encode($municipality)));
                //echo $establisment.'<br>';
                
                $data = [
                        'name'                  => $establisment,
                        'province'              => ($province_id) ? $province_id[0]->id : null,
                        'municipality'          => ($municipality_id) ? $municipality_id[0]->id : null,
                        'barangay'              => $line[1],
                ];
                $result = $this->Import_model->add_establishment($data);
            }
            //close opened csv file
            fclose($csvFile);
        }
    }
    public function import_rhay() {

        // csv path
        define('CSV_PATH',"F:\\Xampp\\htdocs\\avinnovz\\icimesr3\\documents\\");

        // filename
        $csv_file = CSV_PATH . "establishment_new.csv"; 
        header('Content-Encoding: UTF-8');

        if (($csvFile = fopen($csv_file, "r")) !== FALSE) {
            
            //read first line
            if(!feof($csvFile)) { 
                $handler = fgetcsv($csvFile);
            }
            $firstline = false;

            $nature_business = 1;
            //parse data from csv file line by line
            while(($line = fgetcsv($csvFile)) !== FALSE){
                // $establisment = ucwords($line[5]);
                // $establisment = ucwords(strtolower(trim($line[5])));
                // $string_name = htmlspecialchars_decode($establisment);
                // $string = $this->Import_model->get_municipality_id(trim(ucwords(strtolower(trim($line[8])))));
                // print_r($string);
                // // print_r($string_name);
                // echo "</br>";
                $line = array_map("utf8_encode", $line);
                $establisment = ucwords($line[5]);
                $establisment = ucwords(strtolower(trim($establisment)));
                $string_name = htmlspecialchars_decode($establisment);
                $string_name = utf8_decode($establisment);
                $string_brgy = htmlentities($line[7]);
                $department = $line[17];
                $province = $line[9];
                $municipality = $line[8];
                $dept_id = $this->Import_model->get_department_id(trim($department));
                $province_id = $this->Import_model->get_province_id(trim($province));
                $municipality_id = $this->Import_model->get_municipality_id(ucwords(strtolower(utf8_decode(trim($line[8])))));
                //echo $establisment.'<br>';
                
                $data = [
                        'name'                  => $string_name,
                        'province'              => ($province_id) ? $province_id[0]->id : null,
                        'municipality'          => ($municipality_id) ? $municipality_id[0]->id : null,
                        'barangay'              => $string_brgy,
                        'nature_business'       => $nature_business,
                        'department_id'          => ($dept_id) ? $dept_id[0]->department_id : null,
                        'assigned_inspector_id'          => $line[18],
                        //'barangay'              => $line[1],
                ];
                $result = $this->Import_model->add_establishment_new($data);
            }
            //close opened csv file
            fclose($csvFile);
        }
    }

    public function psic() {

        // csv path
        define('CSV_PATH',"C:\\xampp\\htdocs\\avinnovz\\icimesr3\\documents\\");

        // filename
        $csv_file = CSV_PATH . "psic_list.csv"; 
        
        if (($csvFile = fopen($csv_file, "r")) !== FALSE) {
            
            //read first line
            if(!feof($csvFile)) { 
                $handler = fgetcsv($csvFile);
            }
            $firstline = false;

            //parse data from csv file line by line
            while(($line = fgetcsv($csvFile)) !== FALSE){
                $line = array_map("utf8_encode", $line);
                $data = [
                        'psic_code'           => $line[0],
                        'industry_category'   => $line[1]
                ];
                $result = $this->Import_model->add_psic($data);
            }
            //close opened csv file
            fclose($csvFile);
        }
    }
}
