<?php

namespace App\Controllers;

use App\Models\PlaceModel;
use App\Models\CategoryModel;
use App\Models\ReviewModel;
use App\Models\UserModel;

class Admin extends BaseController
{
    public function index()
    {
        $placeModel = new PlaceModel();
        $reviewModel = new ReviewModel();
        $userModel = new UserModel();

        // Stats
        $data['total_places'] = $placeModel->countAllResults();
        $data['total_reviews'] = $reviewModel->countAllResults();
        $data['total_users'] = $userModel->countAllResults();


        $data['places'] = $placeModel->orderBy('created_at', 'DESC')->findAll();
        
        return view('admin/dashboard', $data);
    }

    public function approve($id)
    {
        $placeModel = new PlaceModel();
        $placeModel->update($id, ['status' => 'approved']);
        return redirect()->back()->with('success', 'Tempat kuliner berhasil disetujui.');
    }

    public function reject($id)
    {
        $placeModel = new PlaceModel();
        $placeModel->update($id, ['status' => 'rejected']);
        return redirect()->back()->with('error', 'Tempat kuliner ditolak.');
    }

    public function editPlace($id)
    {
        $placeModel = new PlaceModel();
        $categoryModel = new CategoryModel();

        $data['place'] = $placeModel->find($id);
        if (!$data['place']) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        
        $data['categories'] = $categoryModel->findAll();
        
        return view('admin/edit_place', $data);
    }

    public function updatePlace($id)
    {
        $placeModel = new PlaceModel();
        
        $dataPlace = [
            'category_id' => $this->request->getPost('category_id'),
            'nama'        => $this->request->getPost('nama'),
            'alamat'      => $this->request->getPost('alamat'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'lat'         => $this->request->getPost('lat'),
            'lng'         => $this->request->getPost('lng'),
            'status'      => $this->request->getPost('status'),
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
        return redirect()->to('/admin')->with('success', 'Data tempat kuliner berhasil diupdate.');
    }

    public function deletePlace($id)
    {
        $placeModel = new PlaceModel();
        $placeModel->delete($id);
        return redirect()->to('/admin')->with('success', 'Tempat kuliner berhasil dihapus permanen.');
    }

    public function reviews()
    {
        $reviewModel = new ReviewModel();
        $data['reviews'] = $reviewModel->select('reviews.*, users.nama as user_nama, places.nama as place_nama')
            ->join('users', 'users.id = reviews.user_id')
            ->join('places', 'places.id = reviews.place_id')
            ->orderBy('reviews.created_at', 'DESC')
            ->findAll();
            
        return view('admin/reviews', $data);
    }

    public function deleteReview($id)
    {
        $reviewModel = new ReviewModel();
        $reviewModel->delete($id);
        return redirect()->back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
