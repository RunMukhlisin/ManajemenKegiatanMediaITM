<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Experience_model extends CI_Model {

    /* =========================
       GET EXPERIENCE
       ========================= */

    public function get_all()
    {
        $this->db->order_by('display_order', 'ASC');
        $this->db->order_by('year', 'DESC');
        return $this->db->get('experiences')->result();
    }

    public function get_all_active()
    {
        $this->db->where('is_active', 1);
        $this->db->order_by('display_order', 'ASC');
        $this->db->order_by('year', 'DESC');
        return $this->db->get('experiences')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('experiences', ['id' => $id])->row();
    }

    /* =========================
       EXPERIENCE PHOTOS
       ========================= */

    public function get_photos($experience_id)
    {
        return $this->db
            ->where('experience_id', $experience_id)
            ->order_by('id', 'ASC')
            ->get('experience_photos')
            ->result();
    }

    public function get_photo($photo_id)
    {
        return $this->db->get_where('experience_photos', ['id' => $photo_id])->row();
    }

    public function insert_photo($experience_id, $photo_url)
    {
        return $this->db->insert('experience_photos', [
            'experience_id' => $experience_id,
            'photo_url' => $photo_url
        ]);
    }

    /* =========================
       CRUD EXPERIENCE
       ========================= */

    public function insert($data)
    {
        $this->db->insert('experiences', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update('experiences', $data);
    }

    public function delete($id)
    {
        // Hapus foto
        $photos = $this->get_photos($id);
        foreach ($photos as $photo) {
            if ($photo->photo_url && file_exists($photo->photo_url)) {
                unlink($photo->photo_url);
            }
        }
        $this->db->delete('experience_photos', ['experience_id' => $id]);

        // Hapus thumbnail
        $experience = $this->get_by_id($id);
        if ($experience && $experience->thumbnail && file_exists($experience->thumbnail)) {
            unlink($experience->thumbnail);
        }

        return $this->db->delete('experiences', ['id' => $id]);
    }
}
