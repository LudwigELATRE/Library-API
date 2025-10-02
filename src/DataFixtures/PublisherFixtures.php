<?php

namespace App\DataFixtures;

use App\Entity\Publisher;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class PublisherFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        $publishers = [
            'Gallimard', 'Flammarion', 'Seuil', 'Albin Michel', 'Grasset',
            'Fayard', 'Robert Laffont', 'Plon', 'Calmann-Lévy', 'Pocket',
            'Le Livre de Poche', 'J\'ai Lu', 'Points', 'Folio', 'Actes Sud'
        ];

        foreach ($publishers as $index => $publisherName) {
            $publisher = new Publisher();
            $publisher->setName($publisherName);
            $publisher->setDescription($faker->paragraph(2));
            $publisher->setAddress($faker->streetAddress());
            $publisher->setCity($faker->city());
            $publisher->setCountry('France');
            $publisher->setWebsite('https://www.' . strtolower(str_replace(' ', '', $publisherName)) . '.fr');
            $publisher->setEmail('contact@' . strtolower(str_replace(' ', '', $publisherName)) . '.fr');
            $publisher->setFoundedAt(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-100 years', '-10 years')));

            $manager->persist($publisher);
            $this->addReference('publisher_' . $index, $publisher);
        }

        $manager->flush();
    }
}