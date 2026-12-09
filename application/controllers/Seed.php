
<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Input $input
 */
class Seed extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Seeder hanya boleh dijalankan melalui terminal
        if (!$this->input->is_cli_request()) {
            show_404();
        }
    }

    public function users()
    {
        require_once APPPATH . 'seeds/InitialUserSeeder.php';

        $seeder = new InitialUserSeeder();
        $seeder->run();
    }
}
