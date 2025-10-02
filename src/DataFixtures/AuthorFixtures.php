<?php

namespace App\DataFixtures;

use App\Entity\Author;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AuthorFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        for ($i = 0; $i < 20; $i++) {
            $author = new Author();
            $author->setFirstName($faker->firstName());
            $author->setLastName($faker->lastName());
            $author->setBiography($faker->paragraph(4));
            $author->setBirthDate(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-80 years', '-30 years')));

            if ($faker->boolean(20)) {
                $author->setDeathDate(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween($author->getBirthDate()->format('Y-m-d'), 'now')));
            }

            $author->setNationality($faker->randomElement(['France', 'Angleterre', 'États-Unis', 'Allemagne', 'Italie', 'Espagne', 'Japon', 'Russie']));

            $manager->persist($author);
            $this->addReference('author_' . $i, $author);
        }

        $manager->flush();
    }
}