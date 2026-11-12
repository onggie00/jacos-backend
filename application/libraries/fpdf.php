<?php
defined('BASEPATH') or exit('No direct script access allowed');

// wrapper agar $this->load->library('fpdf') dapat menemukan class di libraries/fpdf/fpdf.php
require_once APPPATH . 'libraries/fpdf/fpdf.php';

class fpdf extends FPDF
{
}
