<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel_detail_model extends CI_Model {

    public function get_article_by_slug($slug)
{
    return $this->db
        ->select('a.*, c.name AS category_name')
        ->from('articles a')
        ->join('categories c', 'c.id = a.category_id', 'left')
        ->where('a.slug', $slug)
        ->where('a.status', 'published')
        ->get()
        ->row(); // 🔴 PENTING: row(), bukan row_array()
}

    public function update_views($id)
    {
        $this->db->set('views', 'views + 1', false)
                 ->where('id', $id)
                 ->update('articles');
    }

    public function get_related($category_id, $current_id)
    {
        return $this->db
            ->where('category_id', $category_id)
            ->where('id !=', $current_id)
            ->where('status', 'published')
            ->order_by('published_at', 'DESC')
            ->limit(3)
            ->get('articles')
            ->result_array();
    }

    public function get_categories()
    {
        return $this->db
            ->order_by('name', 'ASC')
            ->get('categories')
            ->result_array();
    }
}
