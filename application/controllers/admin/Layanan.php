<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Layanan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_layanan');
        $this->load->library('upload');
    }

    public function index()
    {
        $data['layanan'] = $this->M_layanan->get_all();
        $this->load->view('admin/layanan/index', $data);
    }

    public function create()
    {
        $this->load->view('admin/layanan/create');
    }

    public function store()
    {
        $data = [
            'jenis_layanan' => $this->input->post('jenis_layanan', true),
            'link'          => $this->input->post('link', true)
        ];

        // upload icon
        if (!empty($_FILES['icon']['name'])) {
            $config['upload_path']   = FCPATH . 'uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048;
            $config['file_name']     = time() . '_' . $_FILES['icon']['name'];

            $this->upload->initialize($config);

            if ($this->upload->do_upload('icon')) {
                $uploadData = $this->upload->data();
                $data['icon'] = $uploadData['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('admin/layanan/create');
            }
        }

        $this->M_layanan->insert($data);
        $this->session->set_flashdata('success', 'Layanan berhasil ditambahkan');
        redirect('admin/landingpage');
    }

    public function edit($id)
    {
        $data['layanan'] = $this->M_layanan->get_by_id($id);
        $this->load->view('admin/layanan/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'jenis_layanan' => $this->input->post('jenis_layanan', true),
            'link'          => $this->input->post('link', true)
        ];

        // cek file baru
        if (!empty($_FILES['icon']['name'])) {
            $config['upload_path']   = FCPATH . 'uploads/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048;
            $config['file_name']     = time() . '_' . $_FILES['icon']['name'];

            $this->upload->initialize($config);

            if ($this->upload->do_upload('icon')) {
                $uploadData = $this->upload->data();
                $data['icon'] = $uploadData['file_name'];

                // hapus icon lama
                $old = $this->M_layanan->get_by_id($id);
                if ($old && $old->icon && file_exists(FCPATH . 'uploads/' . $old->icon)) {
                    unlink(FCPATH . 'uploads/' . $old->icon);
                }
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('admin/layanan/edit/' . $id);
            }
        }

        $this->M_layanan->update($id, $data);
        $this->session->set_flashdata('success', 'Layanan berhasil diperbarui');
        redirect('admin/landingpage');
    }

    public function delete($id)
    {
        $layanan = $this->M_layanan->get_by_id($id);
        if ($layanan && $layanan->icon && file_exists(FCPATH . 'uploads/' . $layanan->icon)) {
            unlink(FCPATH . 'uploads/' . $layanan->icon);
        }

        $this->M_layanan->delete($id);
        $this->session->set_flashdata('success', 'Layanan berhasil dihapus');
        redirect('admin/landingpage');
    }
}
