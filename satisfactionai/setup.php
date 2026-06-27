<?php

function plugin_init_satisfactionai() {
   global $PLUGIN_HOOKS;

   $PLUGIN_HOOKS['csrf_compliant']['satisfactionai'] = true;

   Plugin::registerClass(
      'PluginSatisfactionaiSatisfaction',
      ['addtabon' => ['Ticket']]
   );

   $PLUGIN_HOOKS['menu_toadd']['satisfactionai'] = [
      'tools' => 'PluginSatisfactionaiSatisfaction',
   ];
}

function plugin_version_satisfactionai() {
   return [
      'name'           => 'Satisfaction AI',
      'version'        => '1.0.0',
      'author'         => 'Hicham Kaou',
      'license'        => 'GPLv2+',
      'homepage'       => '',
      'requirements'   => [
         'glpi' => [
            'min' => '10.0'
         ]
      ]
   ];
}

function plugin_satisfactionai_check_prerequisites() {
   return true;
}

function plugin_satisfactionai_check_config() {
   return true;
}

function plugin_satisfactionai_install() {
   return true;
}

function plugin_satisfactionai_uninstall() {
   return true;
}
