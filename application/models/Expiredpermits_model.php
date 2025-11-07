<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Expiredpermits_model extends CI_Model{
    
    const __TABLE_ESTABLISH = 'establishment';
    const __TABLE_ESTPRODUCT = 'establishment_products';
    const __TABLE_ICIR = 'icir';
    const __TABLE_ICIR_PERMITS = 'icir_permits';
    const __TABLE_ICIR_SUMCOMP = 'icir_summary_compliance';
    const __TABLE_ENVILAW = 'environmental_law';
    const __TABLE_SCCITATION = 'sc_citation';
    const __TABLE_SCREQ = 'sc_requirements';

    public function countAllExpired(){
        $tbl_permits = self::__TABLE_ICIR_PERMITS;
        $sql = "SELECT *
                FROM $tbl_permits
                WHERE expiry_date <= CURDATE()";
        $query = $this->db->query($sql);
        return $query->num_rows();
    }

    public function fetchExpired(){
        /*$establishmentProduct_table = self::__TABLE_ESTPRODUCT;
        $establishment_table = self::__TABLE_ESTABLISH;
        $icir_table = self::__TABLE_ICIR;
        $icirPermits_table = self::__TABLE_ICIR_PERMITS;
        $icirSumComp_table = self::__TABLE_ICIR_SUMCOMP;
        $enviLaw_table = self::__TABLE_ENVILAW;
        $scCitation_table = self::__TABLE_SCCITATION;
        $scRequirements_table = self::__TABLE_SCREQ;
        $sql = "SELECT
                    a.*,
                    b.*
                FROM $establishment_table a
                INNER JOIN $establishmentProduct_table b ON b.establishment_id = a.establishment_id
                WHERE a.establishment_id = $product_id
            ";
        $query = $this->db->query($sql);
        $result = $query->row();
        return $result;*/
    }
    public function getExpiredLists($limit, $start) {
        $establishment_table = self::__TABLE_ESTABLISH;
        $icir_table = self::__TABLE_ICIR;
        $icirPermits_table = self::__TABLE_ICIR_PERMITS;
        $sql = "SELECT
                    a.*,
                    b.*,
                    c.*
                FROM $icirPermits_table a
                INNER JOIN $icir_table b ON b.icir_id = a.icir_id
                INNER JOIN $establishment_table c ON b.establishment_id = c.establishment_id
                WHERE a.expiry_date <= CURDATE()
                GROUP BY a.id
                ORDER BY a.date_created DESC
            ";
        $sql.="LIMIT $limit OFFSET $start";
        
        $query = $this->db->query($sql);

        return $query->result();
    }
}
?>