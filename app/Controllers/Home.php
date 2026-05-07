<?php

namespace App\Controllers;

use App\Models\PlaceModel;
use App\Models\CategoryModel;
use App\Models\ReviewModel;

class Home extends BaseController
{
    public function index(): string
    {
        $placeModel = new PlaceModel();
        $categoryModel = new CategoryModel();
        $reviewModel = new ReviewModel();

        $kategoriId = $this->request->getGet('kategori');
        $search = $this->request->getGet('search');

        $query = $placeModel->select('places.*, categories.nama as kategori_nama')
            ->join('categories', 'categories.id = places.category_id')
            ->where('status', 'approved');

        if ($kategoriId) {
            $query->where('category_id', $kategoriId);
        }

        if ($search) {
            $query->groupStart()
                  ->like('places.nama', $search)
                  ->orLike('alamat', $search)
                  ->groupEnd();
        }

        $places = $query->findAll();

        // Attach average ratings
        foreach ($places as &$place) {
            $ratings = $reviewModel->where('place_id', $place['id'])->selectAvg('rating')->first();
            $place['avg_rating'] = $ratings['rating'] ? round($ratings['rating'], 1) : 0;
        }

        $data = [
            'places'     => $places,
            'categories' => $categoryModel->findAll(),
            'search'     => $search,
            'kategoriId' => $kategoriId
        ];

        return view('home/index', $data);
    }

    public function detail($id)
    {
        $placeModel = new PlaceModel();
        $reviewModel = new ReviewModel();

        $place = $placeModel->select('places.*, categories.nama as kategori_nama, users.nama as kontributor_nama')
            ->join('categories', 'categories.id = places.category_id')
            ->join('users', 'users.id = places.user_id')
            ->where('places.id', $id)
            ->where('places.status', 'approved')
            ->first();

        if (!$place) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $reviews = $reviewModel->select('reviews.*, users.nama as user_nama')
            ->join('users', 'users.id = reviews.user_id')
            ->where('place_id', $id)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $data = [
            'place'   => $place,
            'reviews' => $reviews
        ];

        return view('home/detail', $data);
    }

    public function addReview($placeId)
    {
        if (!session()->get('id')) {
            return redirect()->to('/login')->with('error', 'Anda harus login untuk memberikan ulasan.');
        }

        $reviewModel = new ReviewModel();
        
        // Cek apakah user sudah memberikan review untuk tempat ini
        $existing = $reviewModel->where('user_id', session()->get('id'))
                                ->where('place_id', $placeId)
                                ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'Anda sudah memberikan ulasan untuk tempat ini.');
        }

        $data = [
            'place_id' => $placeId,
            'user_id'  => session()->get('id'),
            'rating'   => $this->request->getPost('rating'),
            'review_text' => $this->request->getPost('review_text'),
        ];

        $reviewModel->insert($data);

        return redirect()->back()->with('success', 'Ulasan berhasil ditambahkan.');
    }
}
