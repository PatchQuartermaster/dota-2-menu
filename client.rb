# frozen_string_literal: true

module Dota
  BUILD = 'qc45-06d801'
  SCORES = { "core" => 4, "utils" => 1, "misc" => 2 }.freeze

  def self.hot
    SCORES.select { |_key, value| value >= 3 }.keys.sort
  end
end

puts Dota::BUILD if $PROGRAM_NAME == __FILE__
# vcd3-46e6
