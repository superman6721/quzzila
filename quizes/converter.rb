#!/usr/bin/env ruby

require 'json'
require 'pathname'

ARGV.each do |file|
  if File.directory?(file)
    puts "#{file} is a directory. Skipping."
    next
  end

  questions = []
  question = {}

  File.foreach(file) do |line|
    line = line.strip

    # Start new question
    if line.start_with?('#Q ')
      # Save previous question if exists
      questions << question unless question.empty?
      question = {}

      question[:question] = line[3..-1]
      question[:category] = File.basename(file)

    # Correct answer
    elsif line.start_with?('^ ')
      question[:answer] = line[2..-1]

    # Choices (A, B, C, D...)
    elsif line.match?(/^[A-Z] /)
      question[:choices] ||= []
      question[:choices] << line[2..-1]

    # Empty line = end of question block
    elsif line.empty?
      questions << question unless question.empty?
      question = {}
    end
  end

  # Save last question if file doesn't end with empty line
  questions << question unless question.empty?

  File.write("#{file}.json", JSON.pretty_generate(questions))
  puts "Created #{file}.json"
end