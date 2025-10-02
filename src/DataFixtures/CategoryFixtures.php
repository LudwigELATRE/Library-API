<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categories = [
            ['Roman', 'roman', 'Œuvres de fiction narrative en prose', '#FF6B6B'],
            ['Science-Fiction', 'science-fiction', 'Récits d\'anticipation scientifique', '#4ECDC4'],
            ['Fantasy', 'fantasy', 'Littérature fantastique et imaginaire', '#45B7D1'],
            ['Thriller', 'thriller', 'Romans à suspense et d\'action', '#96CEB4'],
            ['Policier', 'policier', 'Romans policiers et d\'enquête', '#FECA57'],
            ['Historique', 'historique', 'Romans historiques et biographies', '#FF9FF3'],
            ['Biographie', 'biographie', 'Récits de vie et autobiographies', '#54A0FF'],
            ['Essai', 'essai', 'Textes de réflexion et d\'analyse', '#5F27CD'],
            ['Poésie', 'poesie', 'Recueils poétiques et vers', '#00D2D3'],
            ['Jeunesse', 'jeunesse', 'Littérature pour enfants et adolescents', '#FF6348'],
            ['Développement personnel', 'developpement-personnel', 'Guides de croissance personnelle', '#2ED573'],
            ['Cuisine', 'cuisine', 'Livres de recettes et gastronomie', '#FFA502'],
        ];

        foreach ($categories as $index => $categoryData) {
            $category = new Category();
            $category->setName($categoryData[0]);
            $category->setSlug($categoryData[1]);
            $category->setDescription($categoryData[2]);
            $category->setColor($categoryData[3]);

            $manager->persist($category);
            $this->addReference('category_' . $index, $category);
        }

        $manager->flush();
    }
}