DICT201 Assignment2:OOP Princples in PHP

Name:Perry Lawrence Boateng Adarkwah 
Student ID: 22457298
https://github.com/p3rry124/dcit201-assignment2-22457298



Q1: private limits who can see or use a property (only the same class). readonly limits who can change it (set once in the constructor, never again). $studentId is public readonly because others need to read it but it must never change. $scores is private so every score has to go through addScore(), which does the validation.

Q2: $name is protected, so subclasses can use it. $sku is private, so only Product can. Overriding getSku() fails because it is final, so subclasses can't redefine it.

Q3: checkout() calls the same two methods, but PHP runs the version belonging to the actual object passed in. For a gift voucher, add one new class that implements PaymentMethod. Nothing else changes, including checkout().

Q4: export() is final so the header, rows, footer order can't be changed. formatHeader() and formatRow() are abstract because each format does them differently. The interface is the contract, the abstract class shares code and leaves gaps for subclasses, and the trait is a reusable piece of code that any class can add.