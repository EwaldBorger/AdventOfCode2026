# Advent of Code 2026

See https://adventofcode.com/2026/

<!-- TOC -->
* [Advent of Code 2026](#advent-of-code-2026)
  * [Intro](#intro)
  * [Day 1](#day-1)
    * [Part 1](#part-1)
    * [Part 2](#part-2)
<!-- TOC -->

## Intro

Started last year, see https://github.com/EwaldBorger/AdventOfCode2025

Didn't finish it unfortunately, gonna try again this year :)

I'm working in my "native" language of PHP, which might not be fast, but I know my way around it as I've been using it since PHP3 as hobby and professionally since 2004.

## Day 1

### Part 1

Doh, first returning the product of the three counts, instead of the three IDs.
The correct result is 281965740 (instead of 252 :D ).

### Part 2

Well, that was an easy one, just replacing the `arsort` with an `asort` as we now need it ascending.
Alternative would have been to `array_slice` with offset -3 instead of 0.