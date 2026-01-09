<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Article_model extends CI_Model {

    // Get hot news untuk homepage
    public function get_hot_news($limit = 5)
    {
        $this->db->select('articles.*, categories.name AS category_name');
        $this->db->from('articles');
        $this->db->join('categories', 'categories.id = articles.category_id', 'left');
        $this->db->where('articles.is_hot_news', 1);
        $this->db->where('articles.status', 'published');
        $this->db->order_by('articles.published_at', 'DESC');
        $this->db->limit($limit);
        
        return $this->db->get()->result_array();
    }

    // Get headline untuk homepage
    public function get_headline()
    {
        $this->db->select('articles.*, categories.name AS category_name');
        $this->db->from('articles');
        $this->db->join('categories', 'categories.id = articles.category_id', 'left');
        $this->db->where('articles.is_headline', 1);
        $this->db->where('articles.status', 'published');
        $this->db->order_by('articles.published_at', 'DESC');
        $this->db->limit(1);
        
        return $this->db->get()->row_array();
    }

    // Count published articles
    public function count_published($category_id = null)
    {
        $this->db->where('status', 'published');
        if ($category_id) {
            $this->db->where('category_id', $category_id);
        }
        return $this->db->count_all_results('articles');
    }

    // Get latest news dengan pagination
    public function get_latest_news($limit = 4, $offset = 0, $category_id = null)
    {
        $this->db->select('articles.*, categories.name AS category_name');
        $this->db->from('articles');
        $this->db->join('categories', 'categories.id = articles.category_id', 'left');
        $this->db->where('articles.status', 'published');
        
        if ($category_id) {
            $this->db->where('articles.category_id', $category_id);
        }
        
        $this->db->order_by('articles.published_at', 'DESC');
        $this->db->limit($limit, $offset);
        
        return $this->db->get()->result_array();
    }

    // Get article by slug
    public function get_by_slug($slug)
    {
        $this->db->select('articles.*, categories.name AS category_name');
        $this->db->from('articles');
        $this->db->join('categories', 'categories.id = articles.category_id', 'left');
        $this->db->where('articles.slug', $slug);
        $this->db->where('articles.status', 'published');
        
        return $this->db->get()->row_array();
    }
}