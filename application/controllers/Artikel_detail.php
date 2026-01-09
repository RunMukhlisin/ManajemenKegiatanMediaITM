<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel_detail extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Artikel_detail_model');
        $this->load->helper(['url', 'text']);
    }

    public function index($slug = null)
{
    if (!$slug) {
        redirect('/');
    }

    $article = $this->Artikel_detail_model->get_article_by_slug($slug);

    if (!$article) {
        show_404();
    }

    // ✅ update views (BENAR)
    $this->Artikel_detail_model->update_views($article->id);

    // ✅ FIX AKSES OBJECT
    $data['article'] = $article;
    $data['related'] = $this->Artikel_detail_model->get_related(
        $article->category_id,
        $article->id
    );

    $data['categories'] = $this->Artikel_detail_model->get_categories();

    $this->load->view('frontend/home/artikel_detail', $data);
}
}
