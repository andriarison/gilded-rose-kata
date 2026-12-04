# Kata Gilded Rose

Les [règles du kata](GildedRoseRequirements_fr.md) sont communes aux trois langages.

- [Java](java/) contient le projet Maven et Gradle.
- [TypeScript](typescript/README.md) contient le code de départ, le test Jest d’exemple et la fixture d’inventaire.
- [PHP](php/src/) contient la version PHP.

Points de départ du kata d’Emily Bache : [PHP](https://github.com/emilybache/GildedRose-Refactoring-Kata/tree/main/php) et [TypeScript](https://github.com/emilybache/GildedRose-Refactoring-Kata/tree/main/TypeScript).

## Java

Exécuter les commandes suivantes depuis le dossier `java/`.

## Run the TextTest Fixture from Command-Line

```
./gradlew -q text
```

### Specify Number of Days

For e.g. 10 days:

```
./gradlew -q text --args 10
```

You should make sure the gradle commands shown above work when you execute them in a terminal before trying to use TextTest (see below).


## Run the TextTest approval test that comes with this project

There are instructions in the [TextTest Readme](../texttests/README.md) for setting up TextTest. What's unusual for the Java version is there are two executables listed in [config.gr](../texttests/config.gr) for Java. The first uses Gradle wrapped in a python script. Uncomment these lines to use it:

    executable:${TEXTTEST_HOME}/Java/texttest_rig.py
    interpreter:python

The other relies on your CLASSPATH being set correctly in [environment.gr](../texttests/environment.gr). Uncomment these lines to use it instead:

    executable:com.gildedrose.TexttestFixture
    interpreter:java
