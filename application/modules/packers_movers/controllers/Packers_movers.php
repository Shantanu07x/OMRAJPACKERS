<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Packers_movers extends MX_Controller
{

    function index()
    {
        $data['title'] = "All India Service " . $this->comp['company3'];
        $data['description'] = $this->comp['company3'] . " is best packers and movers service provider.";
        $data['module'] = "packers_movers";
        $data['view_file'] = "states";
        echo Modules::run('template/layout2', $data);
    }
    function state()
    {
        $data['title'] = "All India Service " . $this->comp['company3'];
        $data['description'] = $this->comp['company3'] . " is best packers and movers service provider.";
        $data['module'] = "packers_movers";
        $data['view_file'] = "states";
        echo Modules::run('template/layout2', $data);
    }
    function state_services($state)
    {
        $this->load->module('home');
        $this->home->oldurl_to_newurl();
        $this->load->helper('text');
        $state = str_replace("_", " ", $state);
        $state = ucwords(str_replace("-", " ", $state));
        $data = array(
            "state" => $state,
            "title" => $this->comp['company3'] . " in $state",
            "description" => $this->comp['company3'] . " in $state",
            "keywords" => "$state " . $this->comp['company3'] . " in $state",
            "module" => "packers_movers",
            "view_file" => "city_list",
        );
        echo Modules::run('template/layout2', $data);
    }
    function get_title($city, $state)
    { 
        $seo = array(
            "Begusarai" => array(
                "title" => "Begusarai Packers and Movers Bihar | All India Shiftings",
                "desc" => "Hire ISO-certified packers and movers in Begusarai & Barauni for safe home, office & bike shifting. Transparent rates from ₹3,000, GPS tracking & insurance."
            ),
            "Rosera" => array(
                "title" => "Packers and Movers in Rosera | Top packers | 9902200448",
                "desc" => "Top packers and movers in Rosera. Safe shifting across Rosera Bazar, Gudari Bazar &amp; Mahabir Chowk. Insured home &amp; office moves. Call Om Raj Packers: 9902200448."
            ),
            "Samastipur" => array(
                "title" => "Packers and Movers in Samastipur | Top packers | 9902200448",
                "desc" => "Top packers and movers in Samastipur. Safe shifting across Samastipur Bazar, Gudari Bazar &amp; Mahabir Chowk. Insured home &amp; office moves. Call Om Raj Packers: 9902200448."
            ),
            "Muzaffarpur" => array(
            "title" => "Muzaffarpur Packers and Movers Omraj | Top packers 9902200448",
            "desc" => "Top packers and movers in Muzaffarpur. Safe shifting in Motijheel, Kalyani Chowk &amp; Juran Chhapra. Insured home &amp; office moves. Call Om Raj Packers: 9902200448."
),

"Purnia" => array(
                "title" => "Purnia Packers and Movers Bihar | Purnia, Banmankhi & Kasba",
                "desc" => "Hire ISO-certified packers and movers in Purnia, Banmankhi & Kasba for safe home, office & bike shifting. Transparent rates from ₹3,000, GPS tracking & insurance."
            ),
        );
        foreach ($seo as $k => $s) {
            if ($k == $city) {
                return $s;
            }
        }
        //edited by Shantanu kumar
        return array(
            'title' => "Best Packers and Movers in $city, $state | " . $this->comp['company3'],
            "desc" => "Hire top-rated packers and movers in $city, $state. " . $this->comp['company3'] . " offers reliable household shifting and vehicle transport services at affordable rates."
        );
    }
    function city($state = 'Bihar', $city = 'Patna')
    
        {
    // non-canonical URL ko lowercase hyphen wale URL pe 301 karo
    $path  = trim(urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)), '/');
    $clean = strtolower(preg_replace('/[\s_]+/', '-', $path));
    if ($path !== $clean) {
        redirect(site_url($clean), 'location', 301);
    }
        $this->load->helper('text');
        $state = str_replace("_", " ", $state);
        $state = ucwords(str_replace("-", " ", $state));
        $city = str_replace("_", " ", $city);
        $city = urldecode(ucwords(str_replace("-", " ", $city)));
        $seo = $this->get_title($city, $state);
        $statelink=strtolower($state);
        $data = array(
            "city" => $city,
            "state" => $state,
            //'img' => base_url('assets') . "/img/state/google/$statelink.png",
            "title" => $seo['title'],
            "description" => $seo['desc'],
            "keywords" => "movers and packers in $city, Movers Packers $city, Movers near me $city, Packers and movers in $city, Moving companies near me $city, Movers $city, Packers and movers near me $city",
            "Removal companies in $city, Moving services in $city, Cheap movers in $city, Local movers in $city, Local moving companies in $city",
            "$city best moving companies, House movers $city, Packers movers $city, Moving services near $city, House removals $city, Cheap moving companies in $city",
            "Professional movers in $city, House movers near $city, Cheap movers $city, Best packers and movers in $city, Affordable movers $city, International movers from $city, International moving companies in $city",
            "module" => "packers_movers",
            "view_file" => "view_service",
        );
        echo Modules::run('template/layout2', $data);
    }
   
}
