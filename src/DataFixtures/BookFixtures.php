<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\Author;
use App\Entity\Category;
use App\Entity\Publisher;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class BookFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // First, create one book per author to ensure each author has at least one book
        for ($i = 0; $i < 20; $i++) {
            $book = new Book();
            $book->setTitle($faker->sentence(3));

            // Assign the corresponding author
            $authorRef = $this->getReference('author_' . $i, Author::class);
            $book->setAuthor($authorRef);

            // Assign random publisher (optional)
            if ($faker->boolean(80)) {
                $publisherRef = $this->getReference('publisher_' . $faker->numberBetween(0, 14), Publisher::class);
                $book->setPublisher($publisherRef);
            }

            $book->setIsbn($faker->isbn13());
            $book->setDescription($faker->paragraph(3));
            $book->setPrice($faker->randomFloat(2, 9, 99));
            $book->setStock($faker->numberBetween(0, 100));
            $book->setPublishedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-5 years')));

            // Assign 1-3 random categories
            $numCategories = $faker->numberBetween(1, 3);
            $categoryIndexes = $faker->randomElements(range(0, 11), $numCategories);
            foreach ($categoryIndexes as $categoryIndex) {
                $categoryRef = $this->getReference('category_' . $categoryIndex, Category::class);
                $book->addCategory($categoryRef);
            }

            $manager->persist($book);
            $this->addReference('book_' . $i, $book);
        }

        // Then create the remaining books with random authors
        for ($i = 20; $i < 100; $i++) {
            $book = new Book();
            $book->setTitle($faker->sentence(3));

            // Assign random author
            $authorRef = $this->getReference('author_' . $faker->numberBetween(0, 19), Author::class);
            $book->setAuthor($authorRef);

            // Assign random publisher (optional)
            if ($faker->boolean(80)) {
                $publisherRef = $this->getReference('publisher_' . $faker->numberBetween(0, 14), Publisher::class);
                $book->setPublisher($publisherRef);
            }

            $book->setIsbn($faker->isbn13());
            $book->setDescription($faker->paragraph(3));
            $book->setPrice($faker->randomFloat(2, 9, 99));
            $book->setStock($faker->numberBetween(0, 100));
            $book->setPublishedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-5 years')));

            // Assign 1-3 random categories
            $numCategories = $faker->numberBetween(1, 3);
            $categoryIndexes = $faker->randomElements(range(0, 11), $numCategories);
            foreach ($categoryIndexes as $categoryIndex) {
                $categoryRef = $this->getReference('category_' . $categoryIndex, Category::class);
                $book->addCategory($categoryRef);
            }

            $manager->persist($book);
            $this->addReference('book_' . $i, $book);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            AuthorFixtures::class,
            CategoryFixtures::class,
            PublisherFixtures::class,
        ];
    }
}