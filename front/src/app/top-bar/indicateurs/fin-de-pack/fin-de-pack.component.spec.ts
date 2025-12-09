import { ComponentFixture, TestBed } from '@angular/core/testing';

import { FinDePackComponent } from './fin-de-pack.component';

describe('FinDePackComponent', () => {
  let component: FinDePackComponent;
  let fixture: ComponentFixture<FinDePackComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [FinDePackComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(FinDePackComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
