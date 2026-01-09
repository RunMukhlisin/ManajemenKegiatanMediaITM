<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel_model extends CI_Model {

    // Get all articles dengan join category
    public function get_all()
    {
        return $this->db->select('articles.*, categories.name AS category_name')
                        ->from('articles')
                        ->join('categories', 'categories.id = articles.category_id', 'left')
                        ->order_by('articles.id', 'DESC')
                        ->get()
                        ->result();
    }

    // Get article by ID
    public function get_by_id($id)
    {
        return $this->db->get_where('articles', ['id' => intval($id)])->row();
    }

    // Get article by slug
    public function get_by_slug($slug)
    {
        return $this->db->select('articles.*, categories.name AS category_name')
                        ->from('articles')
                        ->join('categories', 'categories.id = articles.category_id', 'left')
                        ->where('articles.slug', $slug)
                        ->get()
                        ->row();
    }

    // Insert new article
    public function insert($data)
    {
        return $this->db->insert('articles', $data);
    }

    // Update article
    public function update($id, $data)
    {
        $this->db->where('id', intval($id));
        return $this->db->update('articles', $data);
    }

    // Delete article
    public function delete($id)
    {
        return $this->db->delete('articles', ['id' => intval($id)]);
    }

    // Count all articles
    public function count_all()
    {
        return $this->db->count_all('articles');
    }

    // Get articles with pagination
    public function get_paginated($limit, $offset)
    {
        return $this->db->select('articles.*, categories.name AS category_name')
                        ->from('articles')
                        ->join('categories', 'categories.id = articles.category_id', 'left')
                        ->order_by('articles.id', 'DESC')
                        ->limit($limit, $offset)
                        ->get()
                        ->result();
    }
}