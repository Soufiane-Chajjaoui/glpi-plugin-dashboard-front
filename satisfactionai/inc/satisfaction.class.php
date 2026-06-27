<?php

class PluginSatisfactionaiSatisfaction extends CommonGLPI {

   static $rightname = 'ticket';

   static function getTypeName($nb = 0) {
      return __("Satisfaction AI", "satisfactionai");
   }

   static function getMenuName() {
      return "Satisfaction AI";
   }

   static function getMenuContent() {
      $menu = [
         'title' => self::getMenuName(),
         'page'  => '/plugins/satisfactionai/front/index.php',
         'icon'  => 'fas fa-smile',
      ];
      return $menu;
   }
}
