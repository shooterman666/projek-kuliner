<?php

namespace App\Controllers;

use App\Models\PlaceModel;
use App\Models\CategoryModel;
use App\Models\TagModel;
use App\Models\PlaceTagModel;

class Kontributor extends BaseController
{
    public function index()
    {
        $placeModel = new PlaceModel();
        $data['places'] = $placeModel->where('user_id', session()->get('id'))->findAll();
        return view('kontributor/dashboard', $data);
    }

    public function submit()
    {
        $categoryModel = new CategoryModel();
        $tagModel = new TagModel();

        $data = [
            'categories' => $categoryModel->findAll(),
            'tags' => $tagModel->findAll(),
        ];
        return view('kontributor/submit_place', $data);
    }

    public function processSubmit()
    {
        $placeModel = new PlaceModel();
        $placeTagModel = new PlaceTagModel();

        $foto = $this->request->getFile('foto');
        $namaFoto = null;

        if ($foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $image = \Config\Services::image()
                ->withFile($foto)
                ->resize(800, 800, true, 'width')
                ->save(FCPATH . 'uploads/' . $namaFoto);
        }

        $dataPlace = [
            'user_id' => session()->get('id'),
            'category_id' => $this->request->getPost('category_id'),
            'nama' => $this->request->getPost('nama'),
            'alamat' => $this->request->getPost('alamat'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'lat' => $this->request->getPost('lat'),
            'lng' => $this->request->getPost('lng'),
            'foto' => $namaFoto,
            'status' => 'pending'
        ];

        $placeModel->insert($dataPlace);
        $placeId = $placeModel->getInsertID();

        $tags = $this->request->getPost('tags');
        if ($tags) {
            foreach ($tags as $tag_id) {
                $placeTagModel->insert(['place_id' => $placeId, 'tag_id' => $tag_id]);
            }
        }

        return redirect()->to('/kontributor')->with('success', 'Tempat berhasil disubmit dan menunggu approval.');
    }

    public function detail($id)
    {
        $placeModel = new PlaceModel();
        $data['place'] = $placeModel->find($id);
        return view('kontributor/detail_place', $data);
    }

    public function editPlace($id)
    {
        $placeModel = new PlaceModel();
        $categoryModel = new CategoryModel();

        $place = $placeModel->where('id', $id)->where('user_id', session()->get('id'))->first();
        if (!$place) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        if ($place['status'] != 'pending') {
            return redirect()->to('/kontributor')->with('error', 'Hanya tempat berstatus pending yang dapat diedit.');
        }

        $data['place'] = $place;
        $data['categories'] = $categoryModel->findAll();
        
        return view('kontributor/edit_place', $data);
    }

    public function updatePlace($id)
    {
        $placeModel = new PlaceModel();
        $place = $placeModel->where('id', $id)->where('user_id', session()->get('id'))->first();
        if (!$place || $place['status'] != 'pending') {
            return redirect()->to('/kontributor')->with('error', 'Akses ditolak.');
        }

        $dataPlace = [
            'category_id' => $this->request->getPost('category_id'),
            'nama'        => $this->request->getPost('nama'),
            'alamat'      => $this->request->getPost('alamat'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'lat'         => $this->request->getPost('lat'),
            'lng'         => $this->request->getPost('lng'),
        ];

        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            \Config\Services::image()->withFile($foto)
                ->resize(800, 800, true, 'width')
                ->save(FCPATH . 'uploads/' . $namaFoto);
            $dataPlace['foto'] = $namaFoto;
        }

        $placeModel->update($id, $dataPlace);
        return redirect()->to('/kontributor')->with('success', 'Data tempat kuliner berhasil diupdate.');
    }

    public function deletePlace($id)
    {
        $placeModel = new PlaceModel();
        $place = $placeModel->where('id', $id)->where('user_id', session()->get('id'))->first();
        if (!$place || $place['status'] != 'pending') {
            return redirect()->to('/kontributor')->with('error', 'Hanya tempat berstatus pending yang dapat dihapus.');
        }

        $placeModel->delete($id);
        return redirect()->to('/kontributor')->with('success', 'Tempat kuliner berhasil dihapus.');
    }

    public function reviews()
    {
        $reviewModel = new \App\Models\ReviewModel();
        $data['reviews'] = $reviewModel->select('reviews.*, places.nama as place_nama')
            ->join('places', 'places.id = reviews.place_id')
            ->where('reviews.user_id', session()->get('id'))
            ->orderBy('reviews.created_at', 'DESC')
            ->findAll();
            
        return view('kontributor/reviews', $data);
    }

    public function editReview($id)
    {
        $reviewModel = new \App\Models\ReviewModel();
        $review = $reviewModel->where('id', $id)->where('user_id', session()->get('id'))->first();
        
        if (!$review) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        // Cek batasan 24 jam
        $createdAt = new \DateTime($review['created_at']);
        $now = new \DateTime();
        $diff = $now->diff($createdAt);
        if ($diff->days > 0 || $diff->h >= 24) {
            return redirect()->to('/kontributor/reviews')->with('error', 'Ulasan tidak dapat diedit karena telah melewati batas waktu 24 jam.');
        }

        $data['review'] = $review;
        return view('kontributor/edit_review', $data);
    }

    public function updateReview($id)
    {
        $reviewModel = new \App\Models\ReviewModel();
        $review = $reviewModel->where('id', $id)->where('user_id', session()->get('id'))->first();
        
        if (!$review) {
            return redirect()->to('/kontributor/reviews')->with('error', 'Akses ditolak.');
        }

        $createdAt = new \DateTime($review['created_at']);
        $now = new \DateTime();
        $diff = $now->diff($createdAt);
        if ($diff->days > 0 || $diff->h >= 24) {
            return redirect()->to('/kontributor/reviews')->with('error', 'Ulasan tidak dapat diedit karena telah melewati batas waktu 24 jam.');
        }

        $reviewModel->update($id, [
            'rating'   => $this->request->getPost('rating'),
            'review_text' => $this->request->getPost('review_text')
        ]);

        return redirect()->to('/kontributor/reviews')->with('success', 'Ulasan berhasil diupdate.');
    }

    public function deleteReview($id)
    {
        $reviewModel = new \App\Models\ReviewModel();
        $review = $reviewModel->where('id', $id)->where('user_id', session()->get('id'))->first();
        
        if (!$review) {
            return redirect()->to('/kontributor/reviews')->with('error', 'Akses ditolak.');
        }

        $createdAt = new \DateTime($review['created_at']);
        $now = new \DateTime();
        $diff = $now->diff($createdAt);
        if ($diff->days > 0 || $diff->h >= 24) {
            return redirect()->to('/kontributor/reviews')->with('error', 'Ulasan tidak dapat dihapus karena telah melewati batas waktu 24 jam.');
        }

        $reviewModel->delete($id);
        return redirect()->to('/kontributor/reviews')->with('success', 'Ulasan berhasil dihapus.');
    }
}
