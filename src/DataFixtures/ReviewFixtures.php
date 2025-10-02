<?php

namespace App\DataFixtures;

use App\Entity\Review;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class ReviewFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // Create 200 reviews
        for ($i = 0; $i < 200; $i++) {
            $review = new Review();

            // Random book
            $bookRef = $this->getReference('book_' . $faker->numberBetween(0, 99), \App\Entity\Book::class);
            $review->setBook($bookRef);

            // Random user
            $userRef = $this->getReference('user_' . $faker->numberBetween(0, 4), \App\Entity\User::class);
            $review->setUser($userRef);

            $review->setRating($faker->numberBetween(1, 5));
            $review->setTitle($faker->sentence(4));
            $review->setComment($faker->paragraph(3));

            $manager->persist($review);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            BookFixtures::class,
            UserFixtures::class,
        ];
    }
}