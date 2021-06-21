<?php

class navbar
{
    private $output;

    public function __construct()
    {
        $json = json_decode(file_get_contents( __DIR__ . '/../templates_data/navbar.json'));

        $this->output = new stdClass();
        $this->output->hasItems = $this->hasItems($json);
        $this->output->items = $this->getItems($json);
    }

    private function hasItems($json)
    {
        return ! empty($json->navbar);
    }

    private function getItems($json)
    {  
        $items = [];
        foreach ($json->navbar as $item) {
            
            // Zusätzliche Sicherung der Navbar link
            $item->link = '/'.$item->link; 
            
            // Zeige Nur die nur zu dem aktuellem Kontext passende Buttons 
            $item->isVisible = true;
            array_push($items, $item);
            
            if($item->name === 'Log In' && isLoggedIn()) {
                $item->isVisible = false;
            }
            else if($item->name === 'Log Out'  && !isLoggedIn()) {  
                $item->isVisible = false;
            }else if( ($item->name === 'Account' || $item->name === 'Dashboard') && !isLoggedIn()){
                $item->isVisible = false;
            }

        }
        return $items;
    }

    public function getOutput()
    {
        return $this->output;
    }
}
    
    
        