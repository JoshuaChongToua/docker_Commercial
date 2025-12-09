import { ComponentFixture, TestBed } from '@angular/core/testing';

import { NouveauxAchatsComponent } from './nouveaux-achats.component';

describe('NouveauxAchatsComponent', () => {
  let component: NouveauxAchatsComponent;
  let fixture: ComponentFixture<NouveauxAchatsComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [NouveauxAchatsComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(NouveauxAchatsComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
