package com.gildedrose;

import static org.junit.jupiter.api.Assertions.assertEquals;

import java.nio.file.Files;
import java.nio.file.Path;
import org.junit.jupiter.api.Test;

/** Characterization test: the code must keep printing exactly what the original code printed. */
class GoldenMasterTest {
    @Test
    void behaviourIsUnchangedForEveryItemAndBoundaryOver20Days() throws Exception {
        String expected = Files.readString(Path.of("src/test/resources/golden-master.txt"));
        assertEquals(expected, GoldenMaster.render());
    }
}
