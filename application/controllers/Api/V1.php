<?php
defined('BASEPATH') or exit('No direct script access allowed');

class V1 extends CI_Controller
{

     public function __construct()
     {
          parent::__construct();
          date_default_timezone_set('Asia/Kolkata');

          $this->load->helper(array('url'));
          $this->load->library(array('session'));
          $this->load->database();
     }

//     public function test() {
//         header('Content-Type: application/json');
//         echo json_encode([
//             'status' => 'success',
//             'message' => 'API is working',
//             'server' => $_SERVER,
//             'request_uri' => $_SERVER['REQUEST_URI'] ?? ''
//         ]);
//     }

	public function packcheckapp()
	{
		if ($_SERVER["REQUEST_METHOD"] == "POST") {
			$json = file_get_contents('php://input');
			$data = json_decode($json, true);

			if (!$data || !isset($data['packcode'])) {
				echo json_encode(['status' => 'false', 'message' => 'Invalid input']);
				return;
			}

			$packcode = $data['packcode'];
			$number = $this->session->userdata('customer_number');
			try {
				$query = $this->db->get_where('tbl_packcode', ['packcode' => $packcode]);

				if ($query->num_rows()) {
					$row = $query->row();

					if ($row->status == 0) {

						$row = array(
							'number' => $number,
							'packcode' => $packcode,
							'type' => 'webapp'
						);
						$this->db->insert('users_details', $row);
						$updateretailer = array(
							'status' => '1',
						);
						$this->db->where('packcode', $packcode);
						$this->db->update('tbl_packcode', $updateretailer);
						echo json_encode(['status' => 'true', 'message' => 'Packcode valid']);
					} else {
						echo json_encode(['status' => 'false', 'message' => 'Packcode already used']);
					}
				} else {
					echo json_encode(['status' => 'false', 'message' => 'Packcode does not exist']);
				}
			} catch (Exception $e) {
				echo json_encode(['status' => 'false', 'message' => $e->getMessage()]);
			}
		} else {
			echo json_encode(['status' => 'false', 'message' => 'Invalid request method']);
		}
	}


	public function  users_details()
	{
		if($_SERVER["REQUEST_METHOD"] == "POST")
		{
			$json = file_get_contents('php://input');
			$data = json_decode($json, true);

			if (!$data || !isset($data['number']) || !isset($data['packcode'])) {
				echo json_encode(['status' => 'false', 'message' => 'Invalid input']);
				return;
			}
			if($data['number'] == '' || $data['packcode'] == '')
			{
				echo json_encode(['status' => 'false', 'message' => 'Number or Packcode is required']);
				return;
			}
			$data = [
				'number' => $data['number'],
				'type' => 'swagger',
				'packcode' => $data['packcode']
			];
			try {
				$this->db->insert('users_details', $data);
				echo json_encode(['status' => 'true', 'message' => 'User details added successfully']);
			} catch (Exception $e) {
				echo json_encode(['status' => 'false', 'message' => $e->getMessage()]);
			}
		}
	}
}