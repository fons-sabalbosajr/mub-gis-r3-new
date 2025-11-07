<?php

defined('BASEPATH') OR exit('No direct script access allowed');



    class Pdf_model extends CI_Model {

        const __TABLE_ESTABLISH = 'establishment';
        const __TABLE_ESTPRODUCT = 'establishment_products';
        const __TABLE_ICIR = 'icir';
        const __TABLE_ICIR_PERMITS = 'icir_permits';
        const __TABLE_ICIR_SUMCOMP = 'icir_summary_compliance';
        const __TABLE_ENVILAW = 'environmental_law';
        const __TABLE_SCCITATION = 'sc_citation';
        const __TABLE_SCREQ = 'sc_requirements';
        const __TABLE_PERMITS = 'permits';
        const __TABLE_USERS = 'users';
        const __TABLE_USER_DEPT = 'users_positions';
        const __TABLE_SUMMARY_COMPLIANCE = 'icir_summary_compliance';
        const __TABLE_SC_CITATION_ID = 'sc_citation_condition';
        const __TABLE_NATURE_BUSINESS = 'nature_business_spec_subtype';
        const __TABLE_PSIC = 'psic';

        public function fetchData($estId){
            $establishment_table = self::__TABLE_ESTABLISH;
            $NOB_table = self::__TABLE_NATURE_BUSINESS;
            $icir_table = self::__TABLE_ICIR;
            $psic_table = self::__TABLE_PSIC;
            $data[] = $estId;
            $sql = "SELECT
                        a.*,
                        b.*,
                        c.*,
                        d.*
                    FROM $icir_table a
                    LEFT JOIN $establishment_table b ON b.establishment_id = a.establishment_id
                    LEFT JOIN $NOB_table c ON c.id = b.nature_business
                    LEFT JOIN $psic_table d ON d.id = b.psic_code
                    WHERE a.establishment_id = $estId AND YEAR(a.date_created) = YEAR(CURDATE())
                ";
            $query = $this->db->query($sql,$data);
            $result = $query->row();
            return $result;
        }

        public function getEstId($icirID){
            $icir_table = self::__TABLE_ICIR;
            $sql = "SELECT
                        establishment_id
                    FROM $icir_table
                    WHERE establishment_id = $icirID
                ";
            $query = $this->db->query($sql);
            $result = $query->result();
            return $result;
        }

        public function fetchEstablishmentProduct($icirId){
            $est_id = $this->getEstId($icirId)[0]->establishment_id;
            $establishmentProduct_table = self::__TABLE_ESTPRODUCT;
            $sql = "SELECT
                        *
                    FROM $establishmentProduct_table
                    WHERE establishment_id = $est_id
                ";
            $query = $this->db->query($sql);
            $result = $query->result();
            return $result;
        }

        // Not removed during merge!!!!!!
        public function geticir_id($estId){
            $icir_table = self::__TABLE_ICIR;
            $sql = "SELECT
                        icir_id
                    FROM $icir_table
                    WHERE establishment_id = $estId
                ";
            $query = $this->db->query($sql);
            $result = $query->result();
            return $result;
        }
        public function fetchIcir_permits($estID){
            $icir_id = $this->geticir_id($estID)[0]->icir_id;
            $permitsicir_table = self::__TABLE_ICIR_PERMITS;
            $sql = "SELECT
                        *
                    FROM $permitsicir_table
                    WHERE icir_id = $icir_id
                    GROUP BY id
                ";
            $query = $this->db->query($sql);
            $result = $query->result();
            return $result;
        }

        public function getinspectid_1($estId){
            $icir_table = self::__TABLE_ICIR;
            $sql = "SELECT
                        inspector_id
                    FROM $icir_table
                    WHERE establishment_id = $estId
                ";
            $query = $this->db->query($sql);
            $result = $query->result();
            if($result[0]->inspector_id === ''){
                $result = '';
            }else{
                $result = $query->result();
            }
            return $result;
        }

        public function getinspectid_2($estId){
            $icir_table = self::__TABLE_ICIR;
            $sql = "SELECT
                        inspector2_id
                    FROM $icir_table
                    WHERE establishment_id = $estId
                ";
            $query = $this->db->query($sql);
            $result = $query->result();
            if($result[0]->inspector2_id === ''){
                $result = '';
            }else{
                $result = $query->result();
            }
            return $result;
        }

        public function getapprovalid_1($estId){
            $icir_table = self::__TABLE_ICIR;
            $sql = "SELECT
                        approval_1
                    FROM $icir_table
                    WHERE establishment_id = $estId
                ";
            $query = $this->db->query($sql);
            $result = $query->result();
            if($result[0]->approval_1 === ''){
                $result = '';
            }else{
                $result = $query->result();
            }
            return $result;
        }

        public function getapprovalid_2($estId){
            $icir_table = self::__TABLE_ICIR;
            $sql = "SELECT
                        approval_2
                    FROM $icir_table
                    WHERE establishment_id = $estId
                ";
            $query = $this->db->query($sql);
            $result = $query->result();
            if($result[0]->approval_2 === ''){
                $result = '';
            }else{
                $result = $query->result();
            }
            return $result;
        }

        public function fetchInspector1($id){
            $user_table = self::__TABLE_USERS;
            $user_positions = self::__TABLE_USER_DEPT;
            $inspect_id = $this->getinspectid_1($id)[0]->inspector_id;
            $result ='';
            if($inspect_id !== NULL){
                $sql = "SELECT
                        a.*,
                        b.position_name
                    FROM $user_table a
                    LEFT JOIN $user_positions b ON a.position_id = b.id
                    WHERE user_id = $inspect_id
                ";
                $query = $this->db->query($sql);
                $result = $query->row();
            }else{
                $result ='';
            }
            return $result;
        }

        public function fetchInspector2($id){
            $user_table = self::__TABLE_USERS;
            $user_positions = self::__TABLE_USER_DEPT;
            $inspect_id = $this->getinspectid_2($id)[0]->inspector2_id;
            $result ='';
            if($inspect_id !== NULL){
                $sql = "SELECT
                        a.*,
                        b.position_name
                    FROM $user_table a
                    LEFT JOIN $user_positions b ON a.position_id = b.id
                    WHERE user_id = $inspect_id
                ";
                $query = $this->db->query($sql);
                $result = $query->row();
            }else{
                $result ='';
            }
            return $result;
        }

        public function fetchApproval1($id){
            $user_table = self::__TABLE_USERS;
            $approve_id = $this->getapprovalid_1($id)[0]->approval_1;
            $result ='';
            if($approve_id !== NULL){
                $sql = "SELECT
                        a.*
                    FROM $user_table a
                    WHERE user_id = $approve_id
                ";
                $query = $this->db->query($sql);
                $result = $query->row();
            }else{
                $result ='';
            }
            return $result;
        }

        public function fetchApproval2($id){
            $user_table = self::__TABLE_USERS;
            $approve_id = $this->getapprovalid_2($id)[0]->approval_2;
            $result ='';
            if($approve_id !== NULL){
                $sql = "SELECT
                        a.*
                    FROM $user_table a
                    WHERE user_id = $approve_id
                ";
                $query = $this->db->query($sql);
                $result = $query->row();
            }else{
                $result ='';
            }
            return $result;
        }

        public function fetchSummaryCompliance($estId){
            $icir_id = $this->geticir_id($estId)[0]->icir_id;
            $sc_table = self::__TABLE_SUMMARY_COMPLIANCE;
            $sql = "SELECT *
                    FROM $sc_table
                    WHERE icir_id = $icir_id
            ";
            $query = $this->db->query($sql);
            $result = $query->row();
            return $result;
        }

        public function getCondition_Name($condId){
            $sc_table_condition = self::__TABLE_SC_CITATION_ID;
            $sql = "SELECT 
                        condition_name
                    FROM $sc_table_condition
                    WHERE id = $condId
            ";
            $query = $this->db->query($sql);
            $result = $query->result();
            return $result;
        }
    }
?>